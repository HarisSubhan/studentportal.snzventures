<?php

namespace Webkul\Admin\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\StudentPortal\Models\PortalUser;

class CounselorController extends Controller
{
    /**
     * Display a listing of counselors.
     */
    public function index(): View
    {
        $counselors = PortalUser::where('role', 'counselor')
            ->orderBy('name')
            ->paginate(20);

        return view('admin::counselors.index', compact('counselors'));
    }

    /**
     * Show the form for creating a new counselor.
     */
    public function create(): View
    {
        return view('admin::counselors.create');
    }

    /**
     * Store a newly created counselor in storage.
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
            'role' => 'counselor',
            'status' => 'active',
        ]);

        return redirect()->route('admin.counselors.index')
            ->with('success', 'Counselor created successfully.');
    }

    /**
     * Show the form for editing the specified counselor.
     */
    public function edit(PortalUser $counselor): View
    {
        abort_if($counselor->role !== 'counselor', 404);

        return view('admin::counselors.edit', compact('counselor'));
    }

    /**
     * Update the specified counselor in storage.
     */
    public function update(Request $request, PortalUser $counselor): RedirectResponse
    {
        abort_if($counselor->role !== 'counselor', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,' . $counselor->id,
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

        $counselor->update($updateData);

        return redirect()->route('admin.counselors.index')
            ->with('success', 'Counselor updated successfully.');
    }

    /**
      * Remove the specified counselor from storage.
      */
    public function destroy(PortalUser $counselor): RedirectResponse
    {
        abort_if($counselor->role !== 'counselor', 404);

        // Check if counselor has assigned students
        $assignedStudents = PortalUser::where('counselor_id', $counselor->id)->count();

        if ($assignedStudents > 0) {
            return redirect()->route('admin.counselors.index')
                ->with('error', "Cannot delete counselor. They have {$assignedStudents} assigned student(s). Please reassign students first.");
        }

        $counselor->delete();

        return redirect()->route('admin.counselors.index')
            ->with('success', 'Counselor deleted successfully.');
    }

    /**
     * Get counselors for dropdown (JSON response).
     */
    public function getCounselors(): JsonResponse
    {
        $counselors = PortalUser::where('role', 'counselor')
            ->where('status', 'active')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json($counselors);
    }
}