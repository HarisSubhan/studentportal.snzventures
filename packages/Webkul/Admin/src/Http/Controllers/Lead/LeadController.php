<?php

namespace Webkul\Admin\Http\Controllers\Lead;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Webkul\StudentPortal\Models\Application;
use Webkul\StudentPortal\Models\Document;
use Webkul\StudentPortal\Models\PortalUser;
use Webkul\StudentPortal\Http\Controllers\DocumentController;
use Prettus\Repository\Criteria\RequestCriteria;
use Webkul\Admin\DataGrids\Lead\LeadDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\LeadForm;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\Http\Requests\MassUpdateRequest;
use Webkul\Admin\Http\Resources\LeadResource;
use Webkul\Admin\Http\Resources\StageResource;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\Contact\Repositories\PersonRepository;
use Webkul\Lead\Helpers\MagicAI;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Lead\Repositories\PipelineRepository;
use Webkul\Lead\Repositories\ProductRepository;
use Webkul\Lead\Repositories\SourceRepository;
use Webkul\Lead\Repositories\StageRepository;
use Webkul\Lead\Repositories\TypeRepository;
use Webkul\Lead\Services\MagicAIService;
use Webkul\Quote\Repositories\QuoteItemRepository;
use Webkul\Quote\Repositories\QuoteRepository;
use Webkul\Tag\Repositories\TagRepository;
use Webkul\User\Repositories\UserRepository;

class LeadController extends Controller
{
    /**
     * Const variable for supported types.
     */
    const SUPPORTED_TYPES = 'pdf,bmp,jpeg,jpg,png,webp';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected UserRepository $userRepository,
        protected AttributeRepository $attributeRepository,
        protected SourceRepository $sourceRepository,
        protected TypeRepository $typeRepository,
        protected PipelineRepository $pipelineRepository,
        protected StageRepository $stageRepository,
        protected LeadRepository $leadRepository,
        protected ProductRepository $productRepository,
        protected QuoteItemRepository $quoteItemRepository,
        protected QuoteRepository $quoteRepository,
        protected PersonRepository $personRepository
    ) {
        request()->request->add(['entity_type' => 'leads']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(LeadDataGrid::class)->process();
        }

        if (request('pipeline_id')) {
            $pipeline = $this->pipelineRepository->find(request('pipeline_id'));
        } else {
            $pipeline = $this->pipelineRepository->getDefaultPipeline();
        }

        return view('admin::leads.index', [
            'pipeline' => $pipeline,
            'columns' => $this->getKanbanColumns(),
        ]);
    }

    /**
     * Returns a listing of the resource.
     */
    public function get(): JsonResponse
    {
        if (request()->query('pipeline_id')) {
            $pipeline = $this->pipelineRepository->find(request()->query('pipeline_id'));
        } else {
            $pipeline = $this->pipelineRepository->getDefaultPipeline();
        }

        if (request()->query('pipeline_stage_id')) {
            $stages = $pipeline->stages->where('id', request()->query('pipeline_stage_id'));
        } else {
            $stages = $pipeline->stages;
        }

        foreach ($stages as $stage) {
            /**
             * We have to create a new instance of the lead repository every time, which is
             * why we're not using the injected one.
             */
            $query = app(LeadRepository::class)
                ->pushCriteria(app(RequestCriteria::class))
                ->where([
                    'lead_pipeline_id' => $pipeline->id,
                    'lead_pipeline_stage_id' => $stage->id,
                ]);

            if ($userIds = bouncer()->getAuthorizedUserIds()) {
                $query->whereIn('leads.user_id', $userIds);
            }

            $stage->lead_value = (clone $query)->sum('lead_value');

            $data[$stage->sort_order] = (new StageResource($stage))->jsonSerialize();

            $data[$stage->sort_order]['leads'] = [
                'data' => LeadResource::collection($paginator = $query->with([
                    'tags',
                    'type',
                    'source',
                    'user',
                    'person',
                    'person.organization',
                    'pipeline',
                    'pipeline.stages',
                    'stage',
                    'attribute_values',
                ])->orderBy('updated_at', 'desc')->paginate(10)),

                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'from' => $paginator->firstItem(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'to' => $paginator->lastItem(),
                    'total' => $paginator->total(),
                ],
            ];
        }

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $attributes = $this->attributeRepository
            ->where('entity_type', 'leads')
            ->where(function ($query) {
                $query->whereIn('code', ['description', 'title', 'lead_value', 'lead_type_id', 'lead_source_id', 'expected_close_date', 'user_id'])
                    ->orWhere('is_user_defined', 1);
            })
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin::leads.create', compact('attributes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeadForm $request): RedirectResponse|JsonResponse
    {
        Event::dispatch('lead.create.before');

        $data = $request->all();

        $data['status'] = 1;

        if (! empty($data['lead_pipeline_stage_id'])) {
            $stage = $this->stageRepository->findOrFail($data['lead_pipeline_stage_id']);

            $data['lead_pipeline_id'] = $stage->lead_pipeline_id;
        } else {
            if (empty($data['lead_pipeline_id'])) {
                $pipeline = $this->pipelineRepository->getDefaultPipeline();

                $data['lead_pipeline_id'] = $pipeline->id;
            } else {
                $pipeline = $this->pipelineRepository->findOrFail($data['lead_pipeline_id']);
            }

            $stage = $pipeline->stages()->first();

            $data['lead_pipeline_stage_id'] = $stage->id;
        }

        if (in_array($stage->code, ['won-lost', 'rejected'])) {
            $data['closed_at'] = Carbon::now();
        }

        $lead = $this->leadRepository->create($data);

        if (request()->ajax()) {
            return response()->json([
                'message' => trans('admin::app.leads.create-success'),
                'data' => new LeadResource($lead),
            ]);
        }

        Event::dispatch('lead.create.after', $lead);

        session()->flash('success', trans('admin::app.leads.create-success'));

        if (! empty($data['lead_pipeline_id'])) {
            $params['pipeline_id'] = $data['lead_pipeline_id'];
        }

        return redirect()->route('admin.leads.index', $params ?? []);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $attributes = $this->attributeRepository
            ->where('entity_type', 'leads')
            ->where(function ($query) {
                $query->whereIn('code', ['description', 'title', 'lead_value', 'lead_type_id', 'lead_source_id', 'expected_close_date', 'user_id'])
                    ->orWhere('is_user_defined', 1);
            })
            ->orderBy('sort_order', 'asc')
            ->get();

        $lead = $this->leadRepository->findOrFail($id);

        return view('admin::leads.edit', compact('lead', 'attributes'));
    }

    /**
     * Display a resource.
     */
    public function view(int $id)
    {
        $lead = $this->leadRepository->with([
            'tags',
            'type',
            'source',
            'user',
            'person',
            'person.organization',
            'pipeline',
            'pipeline.stages',
            'stage',
            'products',
            'quotes',
            'activities',
            'attribute_values',
            'emails',
        ])->findOrFail($id);

        $userIds = bouncer()->getAuthorizedUserIds();

        if (
            $userIds
            && ! in_array($lead->user_id, $userIds)
        ) {
            return redirect()->route('admin.leads.index');
        }

        // Fetch student portal data if person is linked
        $studentData = null;
        $studentDocuments = [];

        if ($lead->person) {
            // Try to find matching user in student portal by email
            $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
            $studentEmail = $emails[0]['value'] ?? null;

            if ($studentEmail) {
                try {
                    $studentUser = \DB::connection('student_portal')
                        ->table('portal_users')
                        ->where('email', $studentEmail)
                        ->where('role', 'student')
                        ->first();

                    if ($studentUser) {
                        $studentData = $studentUser;

                        // Fetch student application data
                        $application = \DB::connection('student_portal')
                            ->table('portal_applications')
                            ->where('user_id', $studentUser->id)
                            ->first();

                        if ($application) {
                            $studentData->application = $application;
                        }

                        // Fetch student documents
                        $studentDocuments = \DB::connection('student_portal')
                            ->table('portal_documents')
                            ->where('user_id', $studentUser->id)
                            ->get()
                            ->groupBy('category');
                    }
                } catch (\Exception $e) {
                    // If student portal connection fails, continue without student data
                    $studentData = null;
                    $studentDocuments = [];
                }
            }
        }

        return view('admin::leads.view', compact('lead', 'studentData', 'studentDocuments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeadForm $request, int $id): RedirectResponse|JsonResponse
    {
        Event::dispatch('lead.update.before', $id);

        $data = $request->all();

        if (isset($data['lead_pipeline_stage_id'])) {
            $stage = $this->stageRepository->findOrFail($data['lead_pipeline_stage_id']);

            $data['lead_pipeline_id'] = $stage->lead_pipeline_id;
        } else {
            $pipeline = $this->pipelineRepository->getDefaultPipeline();

            $stage = $pipeline->stages()->first();

            $data['lead_pipeline_id'] = $pipeline->id;

            $data['lead_pipeline_stage_id'] = $stage->id;
        }

        $lead = $this->leadRepository->update($data, $id);

        Event::dispatch('lead.update.after', $lead);

        if (request()->ajax()) {
            return response()->json([
                'message' => trans('admin::app.leads.update-success'),
            ]);
        }

        session()->flash('success', trans('admin::app.leads.update-success'));

        if (request()->has('closed_at')) {
            return redirect()->back();
        } else {
            return redirect()->route('admin.leads.index', $data['lead_pipeline_id']);
        }
    }

    /**
     * Update the lead attributes.
     */
    public function updateAttributes(int $id)
    {
        $data = request()->all();

        $attributes = $this->attributeRepository->findWhere([
            'entity_type' => 'leads',
            ['code', 'NOTIN', ['title', 'description']],
        ]);

        Event::dispatch('lead.update.before', $id);

        $lead = $this->leadRepository->update($data, $id, $attributes);

        Event::dispatch('lead.update.after', $lead);

        return response()->json([
            'message' => trans('admin::app.leads.update-success'),
        ]);
    }

    /**
     * Update the lead stage.
     */
    public function updateStage(int $id)
    {
        $this->validate(request(), [
            'lead_pipeline_stage_id' => 'required',
        ]);

        $lead = $this->leadRepository->findOrFail($id);

        $stage = $lead->pipeline->stages()
            ->where('id', request()->input('lead_pipeline_stage_id'))
            ->firstOrFail();

        Event::dispatch('lead.update.before', $id);

        $payload = request()->merge([
            'entity_type' => 'leads',
            'lead_pipeline_stage_id' => $stage->id,
        ])->only([
            'closed_at',
            'lost_reason',
            'lead_pipeline_stage_id',
            'entity_type',
        ]);

        $lead = $this->leadRepository->update($payload, $id, ['lead_pipeline_stage_id']);

        Event::dispatch('lead.update.after', $lead);

        // Sync status to student portal using direct DB query
        try {
            $stageCode = $stage->code;
            // Convert stage code to student portal status format (replace hyphens with underscores)
            $statusCode = str_replace('-', '_', $stageCode);
            
            // Get person email directly from DB
            $person = \DB::table('persons')->where('id', $lead->person_id)->first();
            
            if ($person) {
                $emails = is_array($person->emails) ? $person->emails : (is_string($person->emails) ? json_decode($person->emails, true) : []);
                $studentEmail = $emails[0]['value'] ?? null;
                
                \Log::info("Attempting to sync stage '{$stageCode}' for lead {$lead->id}, person email: " . ($studentEmail ?? 'none'));
                
                if ($studentEmail) {
                $updated = \DB::connection('student_portal')
                    ->table('portal_users')
                    ->where('email', $studentEmail)
                    ->where('role', 'student')
                    ->update(['status' => $statusCode]);
                    
                    if ($updated) {
                        \Log::info("✓ Successfully synced lead stage '{$stageCode}' to student portal status '{$statusCode}' for student {$studentEmail}");
                    } else {
                        \Log::warning("✗ No student found with email {$studentEmail} in student portal");
                    }
                } else {
                    \Log::warning("✗ No email found for person {$lead->person_id}");
                }
            } else {
                \Log::warning("✗ Lead {$lead->id} has no associated person (person_id: {$lead->person_id})");
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to sync lead stage to student portal: ' . $e->getMessage());
        }

        return response()->json([
            'message' => trans('admin::app.leads.update-success'),
        ]);
    }

    /**
     * Search person results.
     */
    public function search(): AnonymousResourceCollection
    {
        if ($userIds = bouncer()->getAuthorizedUserIds()) {
            $results = $this->leadRepository
                ->pushCriteria(app(RequestCriteria::class))
                ->findWhereIn('user_id', $userIds);
        } else {
            $results = $this->leadRepository
                ->pushCriteria(app(RequestCriteria::class))
                ->all();
        }

        return LeadResource::collection($results);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->leadRepository->findOrFail($id);

        try {
            Event::dispatch('lead.delete.before', $id);

            $this->leadRepository->delete($id);

            Event::dispatch('lead.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.leads.destroy-success'),
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.leads.destroy-failed'),
            ], 400);
        }
    }

    /**
     * Mass update the specified resources.
     */
    public function massUpdate(MassUpdateRequest $massUpdateRequest): JsonResponse
    {
        $leads = $this->leadRepository->findWhereIn('id', $massUpdateRequest->input('indices'));

        try {
            foreach ($leads as $lead) {
                Event::dispatch('lead.update.before', $lead->id);

                $lead = $this->leadRepository->find($lead->id);

                $lead?->update(['lead_pipeline_stage_id' => $massUpdateRequest->input('value')]);

                Event::dispatch('lead.update.before', $lead->id);
            }

            return response()->json([
                'message' => trans('admin::app.leads.update-success'),
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'message' => trans('admin::app.leads.update-failed'),
            ], 400);
        }
    }

    /**
     * Mass delete the specified resources.
     */
    public function massDestroy(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        $leads = $this->leadRepository->findWhereIn('id', $massDestroyRequest->input('indices'));

        try {
            foreach ($leads as $lead) {
                Event::dispatch('lead.delete.before', $lead->id);

                $this->leadRepository->delete($lead->id);

                Event::dispatch('lead.delete.after', $lead->id);
            }

            return response()->json([
                'message' => trans('admin::app.leads.destroy-success'),
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.leads.destroy-failed'),
            ]);
        }
    }

    /**
     * Attach product to lead.
     */
    public function addProduct(int $leadId): JsonResponse
    {
        $product = $this->productRepository->updateOrCreate(
            [
                'lead_id' => $leadId,
                'product_id' => request()->input('product_id'),
            ],
            array_merge(
                request()->all(),
                [
                    'lead_id' => $leadId,
                    'amount' => request()->input('price') * request()->input('quantity'),
                ],
            )
        );

        return response()->json([
            'data' => $product,
            'message' => trans('admin::app.leads.update-success'),
        ]);
    }

    /**
     * Remove product attached to lead.
     */
    public function removeProduct(int $id): JsonResponse
    {
        try {
            Event::dispatch('lead.product.delete.before', $id);

            $this->productRepository->deleteWhere([
                'lead_id' => $id,
                'product_id' => request()->input('product_id'),
            ]);

            Event::dispatch('lead.product.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.leads.destroy-success'),
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => trans('admin::app.leads.destroy-failed'),
            ]);
        }
    }

    /**
     * Kanban lookup.
     */
    public function kanbanLookup()
    {
        $params = $this->validate(request(), [
            'column' => ['required'],
            'search' => ['required', 'min:2'],
        ]);

        /**
         * Finding the first column from the collection.
         */
        $column = collect($this->getKanbanColumns())->where('index', $params['column'])->firstOrFail();

        /**
         * Fetching on the basis of column options.
         */
        return app($column['filterable_options']['repository'])
            ->select([$column['filterable_options']['column']['label'].' as label', $column['filterable_options']['column']['value'].' as value'])
            ->where($column['filterable_options']['column']['label'], 'LIKE', '%'.$params['search'].'%')
            ->get()
            ->map
            ->only('label', 'value');
    }

    /**
     * Get columns for the kanban view.
     */
    private function getKanbanColumns(): array
    {
        return [
            [
                'index' => 'id',
                'label' => trans('admin::app.leads.index.kanban.columns.id'),
                'type' => 'integer',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_type' => null,
                'filterable_options' => [],
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'index' => 'lead_value',
                'label' => trans('admin::app.leads.index.kanban.columns.lead-value'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_type' => null,
                'filterable_options' => [],
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'index' => 'user_id',
                'label' => trans('admin::app.leads.index.kanban.columns.sales-person'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_type' => 'searchable_dropdown',
                'filterable_options' => [
                    'repository' => UserRepository::class,
                    'column' => [
                        'label' => 'name',
                        'value' => 'id',
                    ],
                ],
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'index' => 'person.id',
                'label' => trans('admin::app.leads.index.kanban.columns.contact-person'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_options' => [],
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
                'filterable_type' => 'searchable_dropdown',
                'filterable_options' => [
                    'repository' => PersonRepository::class,
                    'column' => [
                        'label' => 'name',
                        'value' => 'id',
                    ],
                ],
            ],
            [
                'index' => 'lead_type_id',
                'label' => trans('admin::app.leads.index.kanban.columns.lead-type'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_type' => 'dropdown',
                'filterable_options' => $this->typeRepository->all(['name as label', 'id as value'])->toArray(),
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'index' => 'lead_source_id',
                'label' => trans('admin::app.leads.index.kanban.columns.source'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_type' => 'dropdown',
                'filterable_options' => $this->sourceRepository->all(['name as label', 'id as value'])->toArray(),
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'index' => 'tags.name',
                'label' => trans('admin::app.leads.index.kanban.columns.tags'),
                'type' => 'string',
                'searchable' => false,
                'search_field' => 'in',
                'filterable' => true,
                'filterable_options' => [],
                'allow_multiple_values' => true,
                'sortable' => true,
                'visibility' => true,
                'filterable_type' => 'searchable_dropdown',
                'filterable_options' => [
                    'repository' => TagRepository::class,
                    'column' => [
                        'label' => 'name',
                        'value' => 'name',
                    ],
                ],
            ],
        ];
    }

    /**
     * Create lead with specified AI.
     */
    public function createByAI()
    {
        $leadData = [];

        $errorMessages = [];

        foreach (request()->file('files') as $file) {
            $lead = $this->processFile($file);

            if (
                isset($lead['status'])
                && $lead['status'] === 'error'
            ) {
                $errorMessages[] = $lead['message'];
            } else {
                $leadData[] = $lead;
            }
        }

        if (isset($errorMessages[0]['code'])) {
            return response()->json(MagicAI::errorHandler($errorMessages[0]['message']));
        }

        if (
            empty($leadData)
            && ! empty($errorMessages)
        ) {
            return response()->json(MagicAI::errorHandler(implode(', ', $errorMessages)), 400);
        }

        if (empty($leadData)) {
            return response()->json(MagicAI::errorHandler(trans('admin::app.leads.no-valid-files')), 400);
        }

        return response()->json([
            'message' => trans('admin::app.leads.create-success'),
            'leads' => $this->createLeads($leadData),
        ]);
    }

    /**
     * Process file.
     *
     * @param  mixed  $file
     */
    private function processFile($file)
    {
        $validator = Validator::make(
            ['file' => $file],
            ['file' => 'required|extensions:'.str_replace(' ', '', self::SUPPORTED_TYPES)]
        );

        if ($validator->fails()) {
            return MagicAI::errorHandler($validator->errors()->first());
        }

        $base64Pdf = base64_encode(file_get_contents($file->getRealPath()));

        $extractedData = MagicAIService::extractDataFromFile($base64Pdf);

        $lead = MagicAI::mapAIDataToLead($extractedData);

        return $lead;
    }

    /**
     * View student portal document (opens in browser).
     */
    public function viewStudentDocument(int $leadId, int $docId)
    {
        $lead = $this->leadRepository->findOrFail($leadId);

        // Fetch document from student portal
        $document = \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('id', $docId)
            ->first();

        if (! $document) {
            abort(404, 'Document not found');
        }

        // Verify this document belongs to the lead's person
        if ($lead->person) {
            $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
            $studentEmail = $emails[0]['value'] ?? null;

            $studentUser = \DB::connection('student_portal')
                ->table('portal_users')
                ->where('email', $studentEmail)
                ->where('role', 'student')
                ->first();

            if (! $studentUser || $document->user_id !== $studentUser->id) {
                abort(403, 'Unauthorized access to document');
            }
            
            // Try student portal storage path with user_id folder
            $studentPortalPath = dirname(__DIR__, 7).'/../student-portal/storage/app/public/documents/'.$document->user_id.'/'.basename($document->path);
        }

        // Try CRM storage first
        $filePath = storage_path('app/public/'.$document->path);

        if (! file_exists($filePath)) {
            // Try student portal storage path with user_id folder
            $studentPortalPath = dirname(__DIR__, 7).'/../student-portal/storage/app/public/documents/'.$document->user_id.'/'.basename($document->path);

            if (file_exists($studentPortalPath)) {
                $filePath = $studentPortalPath;
            } else {
                // Try without user_id folder as fallback
                $studentPortalPath = dirname(__DIR__, 7).'/../student-portal/storage/app/public/'.$document->path;

                if (file_exists($studentPortalPath)) {
                    $filePath = $studentPortalPath;
                } else {
                    abort(404, 'Document file not found');
                }
            }
        }

        return response()->file($filePath, [
            'Content-Type' => mime_content_type($filePath),
            'Content-Disposition' => 'inline; filename="'.$document->original_name.'"',
        ]);
    }

    /**
     * Download student portal document.
     */
    public function downloadStudentDocument(int $leadId, int $docId)
    {
        $lead = $this->leadRepository->findOrFail($leadId);

        // Fetch document from student portal
        $document = \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('id', $docId)
            ->first();

        if (! $document) {
            abort(404, 'Document not found');
        }

        // Verify this document belongs to the lead's person
        if ($lead->person) {
            $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
            $studentEmail = $emails[0]['value'] ?? null;

            $studentUser = \DB::connection('student_portal')
                ->table('portal_users')
                ->where('email', $studentEmail)
                ->where('role', 'student')
                ->first();

            if (! $studentUser || $document->user_id !== $studentUser->id) {
                abort(403, 'Unauthorized access to document');
            }
        }

        // Try CRM storage first
        $filePath = storage_path('app/public/'.$document->path);

        if (! file_exists($filePath)) {
            // Try student portal storage path with user_id folder
            $studentPortalPath = dirname(__DIR__, 7).'/../student-portal/storage/app/public/documents/'.$document->user_id.'/'.basename($document->path);

            if (file_exists($studentPortalPath)) {
                $filePath = $studentPortalPath;
            } else {
                // Try without user_id folder as fallback
                $studentPortalPath = dirname(__DIR__, 7).'/../student-portal/storage/app/public/'.$document->path;

                if (file_exists($studentPortalPath)) {
                    $filePath = $studentPortalPath;
                } else {
                    abort(404, 'Document file not found');
                }
            }
        }

        return response()->file($filePath, [
            'Content-Type' => mime_content_type($filePath),
            'Content-Disposition' => 'attachment; filename="'.$document->original_name.'"',
        ]);
    }

    /**
     * Get the student portal user linked to this lead.
     */
    private function getStudentUser(int $leadId)
    {
        $lead = $this->leadRepository->findOrFail($leadId);

        if (! $lead->person) {
            return null;
        }

        $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
        $studentEmail = $emails[0]['value'] ?? null;

        if (! $studentEmail) {
            return null;
        }

        return \DB::connection('student_portal')
            ->table('portal_users')
            ->where('email', $studentEmail)
            ->where('role', 'student')
            ->first();
    }

    /**
     * Get the student's application for this lead.
     */
    private function getStudentApplication(int $studentUserId)
    {
        return \DB::connection('student_portal')
            ->table('portal_applications')
            ->where('user_id', $studentUserId)
            ->first();
    }

    /**
     * Update student information (name, email, phone, status).
     */
    public function updateStudent(int $id): RedirectResponse|JsonResponse
    {
        $studentUser = $this->getStudentUser($id);

        if (! $studentUser) {
            if (request()->ajax()) {
                return response()->json(['message' => 'No matching student found in portal.'], 400);
            }

            return back()->with('error', 'No matching student found in portal.');
        }

        $data = request()->validate([
            'name'   => 'required|string|max:120',
            'email'  => 'required|email|unique:student_portal.portal_users,email,'.$studentUser->id,
            'phone'  => 'nullable|string|max:30',
            'status' => 'required|in:new,follow_up,prospect,negotiation,won,lost,reject',
            'counselor_id' => 'nullable|exists:student_portal.portal_users,id',
        ]);

        \DB::connection('student_portal')
            ->table('portal_users')
            ->where('id', $studentUser->id)
            ->update([
                'name'   => $data['name'],
                'email'  => $data['email'],
                'phone'  => $data['phone'] ?? null,
                'status' => $data['status'],
                'counselor_id' => $data['counselor_id'] ?? null,
                'updated_at' => now(),
            ]);

        if (request()->ajax()) {
            return response()->json(['message' => 'Student information updated successfully.']);
        }

        return back()->with('success', 'Student information updated successfully.');
    }

    /**
     * Create a new student via the linked lead person.
     */
    public function createStudent(int $id): RedirectResponse|JsonResponse
    {
        $lead = $this->leadRepository->findOrFail($id);

        if (! $lead->person) {
            return back()->with('error', 'Lead has no linked person.');
        }

        $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
        $studentEmail = $emails[0]['value'] ?? request()->input('email');

        $data = request()->validate([
            'name'      => 'nullable|string|max:120',
            'email'     => 'nullable|email|unique:student_portal.portal_users,email',
            'phone'     => 'nullable|string|max:30',
            'status'    => 'nullable|in:new,follow_up,prospect,negotiation,won,lost,reject',
            'password'  => 'nullable|string|min:6',
        ]);

        $studentId = \DB::connection('student_portal')
            ->table('portal_users')
            ->insertGetId([
                'name'   => $data['name'] ?? $lead->person->name,
                'email'  => $data['email'] ?? $studentEmail,
                'phone'  => $data['phone'] ?? null,
                'password' => Hash::make($data['password'] ?? 'password'),
                'role'   => 'student',
                'status' => $data['status'] ?? 'new',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        // Create an empty application for the student
        \DB::connection('student_portal')
            ->table('portal_applications')
            ->insert([
                'user_id' => $studentId,
                'current_stage' => 1,
                'completed' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        if (request()->ajax()) {
            return response()->json(['message' => 'Student created successfully.']);
        }

        return back()->with('success', 'Student created successfully.');
    }

    /**
     * Delete the linked student portal account.
     */
    public function deleteStudent(int $id): RedirectResponse|JsonResponse
    {
        $studentUser = $this->getStudentUser($id);

        if (! $studentUser) {
            return back()->with('error', 'No matching student found in portal.');
        }

        // Delete related data first
        \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('user_id', $studentUser->id)
            ->delete();

        \DB::connection('student_portal')
            ->table('portal_applications')
            ->where('user_id', $studentUser->id)
            ->delete();

        \DB::connection('student_portal')
            ->table('portal_users')
            ->where('id', $studentUser->id)
            ->delete();

        if (request()->ajax()) {
            return response()->json(['message' => 'Student deleted successfully.']);
        }

        return back()->with('success', 'Student deleted successfully.');
    }

    /**
     * Update the student's application data (JSON).
     */
    public function updateStudentApplication(int $id): RedirectResponse|JsonResponse
    {
        $studentUser = $this->getStudentUser($id);

        if (! $studentUser) {
            return back()->with('error', 'No matching student found in portal.');
        }

        $application = $this->getStudentApplication($studentUser->id);

        $data = request()->only([
            'given_name', 'family_name', 'gender', 'dob', 'citizenship',
            'passport_no', 'passport_issue', 'passport_expiry',
            'country_birth', 'place_birth', 'email', 'mobile', 'skype',
            'street', 'city', 'postal', 'country',
            'edu_level', 'institution', 'program', 'degree', 'diploma_title',
            'edu_start', 'edu_end', 'cgpa', 'honors', 'edu_country', 'edu_language',
            'native_lang', 'lang1', 'lang1_level', 'lang1_years',
            'lang2', 'lang2_level', 'lang2_years',
            'preferred_country', 'preferred_universities',
            'company', 'sector', 'position', 'emp_start', 'emp_end',
            'currently_employed', 'stayed_abroad', 'abroad_details',
            'mot_why_program', 'mot_expect', 'mot_suitable', 'mot_goals',
            'medical', 'additional', 'source',
        ]);

        // Filter empty values
        $data = array_filter($data, fn ($value) => $value !== null && $value !== '');

        if ($application) {
            $existingData = json_decode($application->data ?? '{}', true) ?? [];
            $mergedData = array_merge($existingData, $data);

            \DB::connection('student_portal')
                ->table('portal_applications')
                ->where('id', $application->id)
                ->update([
                    'data' => json_encode($mergedData),
                    'updated_at' => now(),
                ]);
        } else {
            \DB::connection('student_portal')
                ->table('portal_applications')
                ->insert([
                    'user_id' => $studentUser->id,
                    'current_stage' => 1,
                    'completed' => 0,
                    'data' => json_encode($data),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if (request()->ajax()) {
            return response()->json(['message' => 'Application data updated successfully.']);
        }

        return back()->with('success', 'Application data updated successfully.');
    }

    /**
     * Upload a document for the linked student.
     */
    public function uploadStudentDocument(int $leadId): RedirectResponse|JsonResponse
    {
        $studentUser = $this->getStudentUser($leadId);

        if (! $studentUser) {
            return back()->with('error', 'No matching student found in portal.');
        }

        request()->validate([
            'slug' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:8192',
        ]);

        $slug = request()->input('slug');
        $label = DocumentController::ADMISSION_DOCS[$slug] ?? DocumentController::VISA_DOCS[$slug] ?? null;

        if (! $label) {
            return back()->with('error', 'Unknown document type.');
        }

        $category = isset(DocumentController::ADMISSION_DOCS[$slug]) ? 'admission' : 'visa';

        $path = request()->file('file')->store("documents/{$studentUser->id}", 'public');

        // Replace existing of same slug
        \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('user_id', $studentUser->id)
            ->where('slug', $slug)
            ->delete();

        \DB::connection('student_portal')
            ->table('portal_documents')
            ->insert([
                'user_id'  => $studentUser->id,
                'slug'     => $slug,
                'label'    => $label,
                'category' => $category,
                'path'     => $path,
                'original_name' => request()->file('file')->getClientOriginalName(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        if (request()->ajax()) {
            return response()->json(['message' => 'Document uploaded successfully.']);
        }

        return back()->with('success', 'Document uploaded successfully.');
    }

    /**
     * Delete a document from the linked student.
     */
    public function deleteStudentDocument(int $leadId, int $docId): RedirectResponse|JsonResponse
    {
        $studentUser = $this->getStudentUser($leadId);

        if (! $studentUser) {
            return back()->with('error', 'No matching student found in portal.');
        }

        $document = \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('id', $docId)
            ->where('user_id', $studentUser->id)
            ->first();

        if (! $document) {
            return back()->with('error', 'Document not found.');
        }

        // Try to delete file from storage
        Storage::disk('public')->delete($document->path);

        \DB::connection('student_portal')
            ->table('portal_documents')
            ->where('id', $docId)
            ->delete();

        if (request()->ajax()) {
            return response()->json(['message' => 'Document deleted successfully.']);
        }

        return back()->with('success', 'Document deleted successfully.');
    }

    /**
     * Create multiple leads.
     */
    private function createLeads($rawLeads): array
    {
        $leads = [];

        foreach ($rawLeads as $rawLead) {
            Event::dispatch('lead.create.before');

            foreach ($rawLead['person']['emails'] as $email) {
                $person = $this->personRepository
                    ->whereJsonContains('emails', [['value' => $email['value']]])
                    ->first();

                if ($person) {
                    $rawLead['person']['id'] = $person->id;

                    break;
                }
            }

            $pipeline = $this->pipelineRepository->getDefaultPipeline();

            $stage = $pipeline->stages()->first();

            $lead = $this->leadRepository->create(array_merge($rawLead, [
                'lead_pipeline_id' => $pipeline->id,
                'lead_pipeline_stage_id' => $stage->id,
            ]));

            Event::dispatch('lead.create.after', $lead);

            $leads[] = $lead;
        }

        return $leads;
    }
}
