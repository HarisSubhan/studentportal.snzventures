<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Tag;
use Webkul\StudentPortal\Models\PortalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounselorController extends Controller
{
    public function dashboard(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $students = PortalUser::where('counselor_id', $user->id)->get();
        return view('portal::counselor.dashboard', compact('students'));
    }

    public function students(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $students = PortalUser::where('counselor_id', $user->id)->get();
        return view('portal::counselor.students', compact('students'));
    }

    public function show(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        return view('portal::counselor.student-show', ['s' => $user, 'tags' => $user->tags]);
    }

    public function updateStatus(Request $r, PortalUser $user)
    {
        $counselor = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $counselor->id, 403);
        $r->validate(['status' => 'required|in:new,follow_up,prospect,negotiation,won,lost,rejected']);
        $user->update(['status' => $r->status]);
        
        // Sync status to CRM lead if a matching lead exists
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
            
            $stageCode = $statusToStageCode[$r->status] ?? null;
            
            if ($stageCode) {
                // Find the lead in CRM by person email (default connection)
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
}
