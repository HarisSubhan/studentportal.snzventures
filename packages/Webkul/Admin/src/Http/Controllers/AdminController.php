<?php

namespace Webkul\Admin\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\StudentPortal\Models\PortalUser;

class AdminController extends Controller
{
    /**
     * Display a listing of admins.
     */
    public function index(): View
    {
        $admins = PortalUser::where('role', 'admin')
            ->orderBy('name')
            ->paginate(20);

        return view('admin::admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin.
     */
    public function create(): View
    {
        return view('admin::admins.create');
    }

    /**
     * Store a newly created admin in storage.
     */
    public function store(Request $request): RedirectResponse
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
            'role' => 'admin',
            'status' => 'active',
        ]);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Admin created successfully.');
    }

    /**
     * Show the form for editing the specified admin.
     */
    public function edit(PortalUser $admin): View
    {
        abort_if($admin->role !== 'admin', 404);

        return view('admin::admins.edit', compact('admin'));
    }

    /**
     * Update the specified admin in storage.
     */
    public function update(Request $request, PortalUser $admin): RedirectResponse
    {
        abort_if($admin->role !== 'admin', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,' . $admin->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = bcrypt($validated['password']);
        }

        $admin->update($updateData);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Admin updated successfully.');
    }

    /**
      * Remove the specified admin from storage.
      */
    public function destroy(PortalUser $admin): RedirectResponse
    {
        abort_if($admin->role !== 'admin', 404);

        $admin->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', 'Admin deleted successfully.');
    }
}