<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Application;
use Webkul\StudentPortal\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard(Request $r)
    {
        $u   = Auth::guard('portal')->user();
        $app = Application::firstOrCreate(['user_id' => $u->id]);
        $docs = Document::where('user_id', $u->id)->get();
        return view('portal::student.dashboard', compact('u', 'app', 'docs'));
    }

    public function leadStatus(Request $r)
    {
        $u = Auth::guard('portal')->user();
        
        // Fetch stages from database to match admin pipeline
        try {
            $stages = \DB::table('lead_pipeline_stages')
                ->where('lead_pipeline_id', 1)
                ->orderBy('sort_order')
                ->pluck('name', 'code')
                ->toArray();
        } catch (\Exception $e) {
            // Fallback to hardcoded stages if database fails
            $stages = [
                'new'        => 'New',
                'follow-up'  => 'Under Review',
                'prospect'   => 'Application Sent',
                'negotiation'=> 'University Accepted',
                'won'        => 'Visa Processing',
                'lost'       => 'Enrolled',
                'reject'     => 'Reject',
            ];
        }
        
        return view('portal::student.lead-status', compact('u', 'stages'));
    }
}
