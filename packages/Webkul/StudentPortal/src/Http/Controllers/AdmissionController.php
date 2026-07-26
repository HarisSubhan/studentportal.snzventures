<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdmissionController extends Controller
{
    public const STAGES = [
        1 => 'Personal & Contact Information',
        2 => 'Education & Language Background',
        3 => 'Employment, Motivation & Documents',
    ];

    public function index(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $app = Application::firstOrCreate(['user_id' => $user->id]);
        return redirect()->route('student.admission.stage', ['n' => $app->current_stage ?: 1]);
    }

    public function stage(Request $r, int $n)
    {
        abort_unless(isset(self::STAGES[$n]), 404);
        $user = Auth::guard('portal')->user();
        $app  = Application::firstOrCreate(['user_id' => $user->id]);
        $data = $app->data ?? [];
        $stages = self::STAGES;
        return view('portal::student.admission.stage'.$n, compact('app', 'data', 'n', 'stages'));
    }

    public function saveStage(Request $r, int $n)
    {
        abort_unless(isset(self::STAGES[$n]), 404);
        $user = Auth::guard('portal')->user();
        $app  = Application::firstOrCreate(['user_id' => $user->id]);
        $data = $app->data ?? [];

        $rules = match ($n) {
            1 => [
                'given_name' => 'required|string|max:80',
                'family_name'=> 'required|string|max:80',
                'gender'     => 'nullable|string|max:20',
                'citizenship'=> 'nullable|string|max:60',
                'passport_no'=> 'nullable|string|max:40',
                'passport_issue'  => 'nullable|date',
                'passport_expiry' => 'nullable|date',
                'dob'        => 'nullable|date',
                'country_birth' => 'nullable|string|max:60',
                'place_birth'   => 'nullable|string|max:80',
                'email'      => 'nullable|email',
                'mobile'     => 'nullable|string|max:30',
                'skype'      => 'nullable|string|max:60',
                'street'     => 'nullable|string|max:200',
                'city'       => 'nullable|string|max:80',
                'postal'     => 'nullable|string|max:20',
                'country'    => 'nullable|string|max:60',
                'emerg_name' => 'nullable|string|max:120',
                'emerg_phone'=> 'nullable|string|max:30',
                'emerg_rel'  => 'nullable|string|max:60',
            ],
            2 => [
                'edu_level'      => 'required|string|max:80',
                'institution'    => 'required|string|max:160',
                'program'        => 'nullable|string|max:160',
                'degree'         => 'nullable|string|max:160',
                'diploma_title'  => 'nullable|string|max:160',
                'edu_start'      => 'nullable|date',
                'edu_end'        => 'nullable|date',
                'cgpa'           => 'nullable|string|max:10',
                'honors'         => 'nullable|string|max:200',
                'edu_country'    => 'nullable|string|max:60',
                'edu_language'   => 'nullable|string|max:60',
                'native_lang'    => 'nullable|string|max:60',
                'lang1' => 'nullable|string|max:60',
                'lang1_level' => 'nullable|string|max:30',
                'lang1_years' => 'nullable|string|max:10',
                'lang2' => 'nullable|string|max:60',
                'lang2_level' => 'nullable|string|max:30',
                'lang2_years' => 'nullable|string|max:10',
                'preferred_country' => 'required|string|max:60',
                'preferred_universities' => 'nullable|string|max:500',
            ],
            3 => [
                'company'     => 'nullable|string|max:160',
                'sector'      => 'nullable|string|max:120',
                'position'    => 'nullable|string|max:120',
                'emp_start'   => 'nullable|date',
                'emp_end'     => 'nullable|date',
                'currently_employed' => 'nullable|boolean',
                'activities'  => 'nullable|string|max:1000',
                'stayed_abroad' => 'nullable|boolean',
                'abroad_details' => 'nullable|string|max:500',
                'mot_why_program' => 'nullable|string|max:1500',
                'mot_expect'      => 'nullable|string|max:1500',
                'mot_suitable'    => 'nullable|string|max:1500',
                'mot_goals'       => 'nullable|string|max:1500',
                'medical'   => 'nullable|string|max:500',
                'additional'=> 'nullable|string|max:500',
                'source'    => 'nullable|string|max:120',
            ],
            default => [],
        };

        $valid = $r->validate($rules);
        $data  = array_merge($data, $valid);
        $app->data = $data;
        $app->current_stage = min(max($app->current_stage, $n + 1), 3);
        if ($n === 3) {
            $app->completed = true;
            $app->current_stage = 3;
        }
        $app->save();

        if ($n < 3) {
            return redirect()->route('student.admission.stage', ['n' => $n + 1])->with('ok', 'Stage saved.');
        }
        return redirect()->route('student.documents')->with('ok', 'Admission form complete. Now upload your documents.');
    }
}
