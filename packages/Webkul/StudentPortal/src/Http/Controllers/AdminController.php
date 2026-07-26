<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\PortalUser;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('portal::admin.dashboard', [
            'studentsCount'  => PortalUser::where('role', 'student')->count(),
            'counselorCount' => PortalUser::where('role', 'counselor')->count(),
        ]);
    }

    public function users()
    {
        $users      = PortalUser::orderBy('role')->get();
        $counselors = PortalUser::where('role', 'counselor')->get();
        return view('portal::admin.users', compact('users', 'counselors'));
    }

    public function assignCounselor(Request $r, PortalUser $user)
    {
        $r->validate(['counselor_id' => 'nullable|exists:portal_users,id']);
        $user->update(['counselor_id' => $r->counselor_id]);
        return back()->with('ok', 'Counselor assigned.');
    }
}
