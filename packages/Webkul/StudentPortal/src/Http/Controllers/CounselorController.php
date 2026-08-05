<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Tag;
use Webkul\StudentPortal\Models\Application;
use Webkul\StudentPortal\Models\Document;
use Webkul\StudentPortal\Models\PortalUser;
use Webkul\StudentPortal\Helpers\PipelineHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Webkul\StudentPortal\Http\Controllers\DocumentController;

class CounselorController extends Controller
{
    public function dashboard(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $students = PortalUser::where('counselor_id', $user->id)->get();
        $statusLabels = PipelineHelper::getStageLabels();
        $statusColors = PipelineHelper::getStageColors();
        return view('portal::counselor.dashboard', compact('students', 'statusLabels', 'statusColors'));
    }

    public function students(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $students = PortalUser::where('counselor_id', $user->id)
            ->with(['application', 'documents', 'tags'])
            ->get();
        $statusLabels = PipelineHelper::getStageLabels();
        $statusColors = PipelineHelper::getStageColors();
        return view('portal::counselor.students', compact('students', 'statusLabels', 'statusColors'));
    }

    public function create(Request $r)
    {
        $statusLabels = PipelineHelper::getStageLabels();
        return view('portal::counselor.student-create', compact('statusLabels'));
    }

    public function store(Request $r)
    {
        $counselor = Auth::guard('portal')->user();
        $data = $r->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
            'status' => 'required|in:new,follow_up,prospect,negotiation,won,lost,rejected',
        ]);

        $student = PortalUser::create([
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'counselor_id' => $counselor->id,
            'status' => $data['status'],
        ]);

        // Create empty application
        Application::create(['user_id' => $student->id]);

        return redirect()->route('counselor.students')->with('ok', 'Student created successfully.');
    }

    public function show(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $user->load(['application', 'documents', 'tags']);
        $statusLabels = PipelineHelper::getStageLabels();
        $statusColors = PipelineHelper::getStageColors();
        return view('portal::counselor.student-show', ['s' => $user, 'tags' => $user->tags, 'statusLabels' => $statusLabels, 'statusColors' => $statusColors]);
    }

    public function edit(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $statusLabels = PipelineHelper::getStageLabels();
        return view('portal::counselor.student-edit', ['s' => $user, 'statusLabels' => $statusLabels]);
    }

    public function update(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $data = $r->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:new,follow_up,prospect,negotiation,won,lost,rejected',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        // Sync status to CRM lead if a matching lead exists
        $this->syncStatusToCrm($user, $data['status']);

        return redirect()->route('counselor.student.show', $user)->with('ok', 'Student updated successfully.');
    }

    public function destroy(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $user->delete();
        return redirect()->route('counselor.students')->with('ok', 'Student deleted successfully.');
    }

    public function admission(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $app = Application::firstOrCreate(['user_id' => $user->id]);
        $data = $app->data ?? [];
        return view('portal::counselor.student-admission', ['s' => $user, 'app' => $app, 'data' => $data]);
    }

    public function documents(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $docs = Document::where('user_id', $user->id)->get()->keyBy('slug');
        return view('portal::counselor.student-documents', [
            's'             => $user,
            'admissionDocs' => DocumentController::ADMISSION_DOCS,
            'visaDocs'      => DocumentController::VISA_DOCS,
            'uploaded'      => $docs,
        ]);
    }

    public function uploadDocument(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $r->validate([
            'slug' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:8192',
        ]);

        $slug = $r->input('slug');
        $label = DocumentController::ADMISSION_DOCS[$slug] ?? DocumentController::VISA_DOCS[$slug] ?? null;
        abort_unless($label, 422, 'Unknown document type');
        $category = isset(DocumentController::ADMISSION_DOCS[$slug]) ? 'admission' : 'visa';

        $path = $r->file('file')->store("documents/{$user->id}", 'public');

        // replace existing of same slug
        Document::where('user_id', $user->id)->where('slug', $slug)->delete();

        Document::create([
            'user_id'  => $user->id,
            'slug'     => $slug,
            'label'    => $label,
            'category' => $category,
            'path'     => $path,
            'original_name' => $r->file('file')->getClientOriginalName(),
        ]);

        return back()->with('ok', "Uploaded: {$label}");
    }

    public function destroyDocument(Request $r, PortalUser $user, Document $doc)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        abort_unless($doc->user_id === $user->id, 403);
        Storage::disk('public')->delete($doc->path);
        $doc->delete();
        return back()->with('ok', 'Document removed.');
    }

    public function updateStatus(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $r->validate(['status' => 'required|in:new,follow_up,prospect,negotiation,won,lost,rejected']);
        $user->update(['status' => $r->status]);
        
        $this->syncStatusToCrm($user, $r->status);
        
        return back()->with('ok', 'Status updated');
    }

    public function addTag(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $r->validate(['label' => 'required|string|max:60']);
        Tag::create([
            'user_id' => $user->id,
            'counselor_id' => $counselor->id,
            'label' => $r->label,
            'color' => $r->color ?: 'navy',
        ]);
        return back()->with('ok', 'Tag added');
    }

    public function deleteTag(Request $r, PortalUser $user, Tag $tag)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        abort_unless($tag->user_id === $user->id, 403);
        $tag->delete();
        return back()->with('ok', 'Tag removed');
    }

    private function syncStatusToCrm(PortalUser $user, string $status)
    {
        try {
            $statusToStageCode = [
                'new' => 'new',
                'follow_up' => 'follow-up',
                'prospect' => 'prospect',
                'negotiation' => 'negotiation',
                'won' => 'won',
                'lost' => 'lost',
                'rejected' => 'reject',
            ];
            
            $stageCode = $statusToStageCode[$status] ?? null;
            
            if ($stageCode) {
                $person = \DB::connection('mysql')
                    ->table('persons')
                    ->whereRaw("JSON_CONTAINS(emails, '{\"value\": \"{$user->email}\"}')")
                    ->first();
                
                if ($person) {
                    $stage = \DB::connection('mysql')
                        ->table('lead_pipeline_stages')
                        ->where('code', $stageCode)
                        ->first();
                    
                    if ($stage) {
                        \DB::connection('mysql')
                            ->table('leads')
                            ->where('person_id', $person->id)
                            ->update(['lead_pipeline_stage_id' => $stage->id]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to sync counselor status to CRM: ' . $e->getMessage());
        }
    }
}