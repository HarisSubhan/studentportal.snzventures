<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Application;
use Webkul\StudentPortal\Models\Document;
use Webkul\StudentPortal\Helpers\PipelineHelper;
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
        $stages = PipelineHelper::getStageLabels();
        
        return view('portal::student.lead-status', compact('u', 'stages'));
    }
}
