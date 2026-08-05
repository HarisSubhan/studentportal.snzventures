<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        return view('portal::settings.index');
    }

    public function updateProfile(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $data = $r->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,'.$user->id,
            'phone' => 'nullable|string|max:30',
        ]);
        $user->update($data);

        return back()->with('ok', 'Profile updated.');
    }

    public function updatePassword(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $r->validate([
            'current' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);
        if (! Hash::check($r->current, $user->password)) {
            return back()->withErrors(['current' => 'Current password incorrect.']);
        }
        $user->update(['password' => $r->password]);

        return back()->with('ok', 'Password changed.');
    }
}
