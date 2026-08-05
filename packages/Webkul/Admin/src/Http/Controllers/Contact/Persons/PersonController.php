<?php

namespace Webkul\Admin\Http\Controllers\Contact\Persons;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Prettus\Repository\Criteria\RequestCriteria;
use Webkul\Admin\DataGrids\Contact\PersonDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\AttributeForm;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\Http\Resources\PersonResource;
use Webkul\Contact\Repositories\PersonRepository;

class PersonController extends Controller
{
    /**
     * Create a new class instance.
     *
     * @return void
     */
    public function __construct(protected PersonRepository $personRepository)
    {
        request()->request->add(['entity_type' => 'persons']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(PersonDataGrid::class)->process();
        }

        // Get counselors for the dropdown
        $counselors = DB::connection('student_portal')
            ->table('portal_users')
            ->where('role', 'counselor')
            ->select('id', 'name', 'email')
            ->get();

        return view('admin::contacts.persons.index', compact('counselors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin::contacts.persons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttributeForm $request): RedirectResponse|JsonResponse
    {
        Event::dispatch('contacts.person.create.before');

        $person = $this->personRepository->create($request->all());

        Event::dispatch('contacts.person.create.after', $person);

        if (request()->ajax()) {
            return response()->json([
                'data' => $person,
                'message' => trans('admin::app.contacts.persons.index.create-success'),
            ]);
        }

        session()->flash('success', trans('admin::app.contacts.persons.index.create-success'));

        return redirect()->route('admin.contacts.persons.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $person = $this->findPerson($id);

        return view('admin::contacts.persons.view', compact('person'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $person = $this->findPerson($id);

        return view('admin::contacts.persons.edit', compact('person'));
    }

    /**
     * Find a person by CRM ID or student portal user ID.
     *
     * The PersonDataGrid fetches records from the student_portal database,
     * so the ID passed from the datagrid is the portal_users ID, not the
     * CRM persons table ID. This method resolves the correct CRM person
     * by first checking the persons table, and if not found, looking up
     * the student portal user by ID and finding the matching CRM person
     * via email.
     */
    private function findPerson(int $id)
    {
        $person = $this->personRepository->find($id);

        if ($person) {
            return $person;
        }

        $portalUser = DB::connection('student_portal')
            ->table('portal_users')
            ->where('id', $id)
            ->first();

        if ($portalUser && $portalUser->email) {
            $person = $this->personRepository->findOneWhere([
                ['emails', 'like', '%' . $portalUser->email . '%'],
            ]);

            if ($person) {
                return $person;
            }
        }

        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeForm $request, int $id): RedirectResponse|JsonResponse
    {
        Event::dispatch('contacts.person.update.before', $id);

        $person = $this->personRepository->update($request->all(), $id);

        Event::dispatch('contacts.person.update.after', $person);

        if (request()->ajax()) {
            return response()->json([
                'data' => $person,
                'message' => trans('admin::app.contacts.persons.index.update-success'),
            ], 200);
        }

        session()->flash('success', trans('admin::app.contacts.persons.index.update-success'));

        return redirect()->route('admin.contacts.persons.index');
    }

    /**
     * Get all counselors.
     */
    public function getCounselors(): JsonResponse
    {
        $counselors = DB::connection('student_portal')
            ->table('portal_users')
            ->where('role', 'counselor')
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($counselors);
    }

    /**
     * Assign counselor to student.
     */
    public function assignCounselor(): JsonResponse
    {
        $studentId = request()->input('student_id');
        $counselorId = request()->input('counselor_id');

        try {
            DB::connection('student_portal')
                ->table('portal_users')
                ->where('id', $studentId)
                ->update(['counselor_id' => $counselorId]);

            return response()->json([
                'message' => trans('admin::app.response.save-success-message'),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => trans('admin::app.response.error'),
            ], 400);
        }
    }

    /**
     * Search person results.
     */
    public function search(): JsonResource
    {
        $personRepository = $this->personRepository
            ->pushCriteria(app(RequestCriteria::class));

        if ($searchTerm = request()->query('query')) {
            $personRepository = $personRepository->scopeQuery(function ($query) use ($searchTerm) {
                return $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%'.$searchTerm.'%')
                        ->orWhere('emails', 'like', '%'.$searchTerm.'%')
                        ->orWhere('contact_numbers', 'like', '%'.$searchTerm.'%');
                });
            });
        }

        if ($userIds = bouncer()->getAuthorizedUserIds()) {
            $persons = $personRepository->findWhereIn('user_id', $userIds);
        } else {
            $persons = $personRepository->all();
        }

        return PersonResource::collection($persons);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            // Delete from the student_portal portal_users table (source of datagrid data)
            $deleted = DB::connection('student_portal')
                ->table('portal_users')
                ->where('id', $id)
                ->delete();

            if (! $deleted) {
                return response()->json([
                    'message' => trans('admin::app.contacts.persons.index.delete-failed'),
                ], 400);
            }

            // Also try to delete the corresponding CRM person if it exists
            try {
                $person = $this->personRepository->find($id);

                if ($person) {
                    Event::dispatch('contacts.person.delete.before', $person);

                    $person->delete();

                    Event::dispatch('contacts.person.delete.after', $person);
                }
            } catch (Exception $e) {
                // Ignore errors when deleting CRM person — the portal_users record was already deleted
            }

            return response()->json([
                'message' => trans('admin::app.contacts.persons.index.delete-success'),
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.contacts.persons.index.delete-failed'),
            ], 400);
        }
    }

    /**
     * Mass destroy the specified resources from storage.
     */
    public function massDestroy(MassDestroyRequest $request): JsonResponse
    {
        try {
            $persons = $this->personRepository->findWhereIn('id', $request->input('indices', []));

            $deletedCount = 0;

            $blockedCount = 0;

            foreach ($persons as $person) {
                if (
                    $person->leads
                    && $person->leads->count() > 0
                ) {
                    $blockedCount++;

                    continue;
                }

                Event::dispatch('contact.person.delete.before', $person);

                $this->personRepository->delete($person->id);

                Event::dispatch('contact.person.delete.after', $person);

                $deletedCount++;
            }

            $statusCode = 200;

            switch (true) {
                case $deletedCount > 0 && $blockedCount === 0:
                    $message = trans('admin::app.contacts.persons.index.all-delete-success');

                    break;

                case $deletedCount > 0 && $blockedCount > 0:
                    $message = trans('admin::app.contacts.persons.index.partial-delete-warning');

                    break;

                case $deletedCount === 0 && $blockedCount > 0:
                    $message = trans('admin::app.contacts.persons.index.none-delete-warning');

                    $statusCode = 400;

                    break;

                default:
                    $message = trans('admin::app.contacts.persons.index.no-selection');

                    $statusCode = 400;

                    break;
            }

            return response()->json(['message' => $message], $statusCode);
        } catch (Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.contacts.persons.index.delete-failed'),
            ], 400);
        }
    }
}
