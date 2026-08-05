<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsentController extends Controller
{
    public function show(Request $r)
    {
        $user = Auth::guard('portal')->user();
        if ($user->consent_accepted_at) {
            return redirect()->route('student.dashboard');
        }

        return view('portal::auth.consent');
    }

    public function accept(Request $r)
    {
        $r->validate([
            'agree' => 'accepted',
            'full_name' => 'required|string|max:120',
            'passport' => 'nullable|string|max:40',
        ]);
        $u = Auth::guard('portal')->user();
        $u->consent_accepted_at = now();
        $u->save();

        return redirect()->route('student.dashboard')->with('ok', 'Consent recorded. Welcome!');
    }
}
