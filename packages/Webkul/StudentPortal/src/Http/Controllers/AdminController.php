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
        $users      = PortalUser::where('role', 'student')->orderBy('name')->get();
        $counselors = PortalUser::where('role', 'counselor')->get();
        return view('portal::admin.users', compact('users', 'counselors'));
    }

    public function counselors()
    {
        $counselors = PortalUser::where('role', 'counselor')->orderBy('name')->get();
        return view('portal::admin.counselors', compact('counselors'));
    }

    public function createCounselor()
    {
        return view('portal::admin.counselors-create');
    }

    public function storeCounselor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ]);

        PortalUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => bcrypt($validated['password']),
            'role' => 'counselor',
            'status' => 'active',
        ]);

        return redirect()->route('portal-admin.counselors')
            ->with('ok', 'Counselor created successfully.');
    }

    public function assignCounselor(Request $r, PortalUser $user)
    {
        $r->validate(['counselor_id' => 'nullable|exists:student_portal.portal_users,id']);
        $user->update(['counselor_id' => $r->counselor_id]);
        return back()->with('ok', 'Counselor assigned.');
    }
}
