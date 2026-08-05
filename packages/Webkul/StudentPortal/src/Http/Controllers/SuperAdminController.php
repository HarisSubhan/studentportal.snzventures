<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\PortalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        return view('portal::super-admin.dashboard', [
            'portalAdminsCount' => PortalUser::where('role', 'admin')->count(),
            'counselorsCount'   => PortalUser::where('role', 'counselor')->count(),
            'studentsCount'     => PortalUser::where('role', 'student')->count(),
        ]);
    }

    // ==================== PORTAL ADMINS ====================

    public function portalAdmins()
    {
        $admins = PortalUser::where('role', 'admin')->orderBy('name')->get();
        return view('portal::super-admin.portal-admins.index', compact('admins'));
    }

    public function createPortalAdmin()
    {
        return view('portal::super-admin.portal-admins.create');
    }

    public function storePortalAdmin(Request $r)
    {
        $data = $r->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|unique:student_portal.portal_users,email',
            'phone'    => 'nullable|string|max:30',
            'password' => 'required|min:6|confirmed',
        ]);
        $data['role'] = 'admin';
        PortalUser::create($data);
        return redirect()->route('super-admin.portal-admins')->with('ok', 'Portal Admin created.');
    }

    public function editPortalAdmin(PortalUser $portalAdmin)
    {
        abort_if($portalAdmin->role !== 'admin', 404);
        return view('portal::super-admin.portal-admins.edit', compact('portalAdmin'));
    }

    public function updatePortalAdmin(Request $r, PortalUser $portalAdmin)
    {
        abort_if($portalAdmin->role !== 'admin', 404);
        $data = $r->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,' . $portalAdmin->id,
            'phone' => 'nullable|string|max:30',
        ]);
        $portalAdmin->update($data);
        return redirect()->route('super-admin.portal-admins')->with('ok', 'Portal Admin updated.');
    }

    public function destroyPortalAdmin(PortalUser $portalAdmin)
    {
        abort_if($portalAdmin->role !== 'admin', 404);
        $portalAdmin->delete();
        return back()->with('ok', 'Portal Admin deleted.');
    }

    public function togglePortalAdminStatus(PortalUser $portalAdmin)
    {
        abort_if($portalAdmin->role !== 'admin', 404);
        $portalAdmin->update(['status' => $portalAdmin->status === 'active' ? 'disabled' : 'active']);
        return back()->with('ok', 'Portal Admin status updated.');
    }

    public function resetPortalAdminPassword(Request $r, PortalUser $portalAdmin)
    {
        abort_if($portalAdmin->role !== 'admin', 404);
        $r->validate(['password' => 'required|min:6|confirmed']);
        $portalAdmin->update(['password' => Hash::make($r->password)]);
        return back()->with('ok', 'Password reset successfully.');
    }

    // ==================== COUNSELORS ====================

    public function counselors()
    {
        $counselors = PortalUser::where('role', 'counselor')
            ->with('portalAdmin') // if you add portal_admin_id later
            ->orderBy('name')
            ->get();
        $portalAdmins = PortalUser::where('role', 'admin')->orderBy('name')->get();
        return view('portal::super-admin.counselors.index', compact('counselors', 'portalAdmins'));
    }

    public function createCounselor()
    {
        $portalAdmins = PortalUser::where('role', 'admin')->orderBy('name')->get();
        return view('portal::super-admin.counselors.create', compact('portalAdmins'));
    }

    public function storeCounselor(Request $r)
    {
        $data = $r->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|unique:student_portal.portal_users,email',
            'phone'    => 'nullable|string|max:30',
            'password' => 'required|min:6|confirmed',
        ]);
        $data['role'] = 'counselor';
        PortalUser::create($data);
        return redirect()->route('super-admin.counselors')->with('ok', 'Counselor created.');
    }

    public function editCounselor(PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $portalAdmins = PortalUser::where('role', 'admin')->orderBy('name')->get();
        return view('portal::super-admin.counselors.edit', compact('counselor', 'portalAdmins'));
    }

    public function updateCounselor(Request $r, PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $data = $r->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|unique:student_portal.portal_users,email,' . $counselor->id,
            'phone' => 'nullable|string|max:30',
        ]);
        $counselor->update($data);
        return redirect()->route('super-admin.counselors')->with('ok', 'Counselor updated.');
    }

    public function destroyCounselor(PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $counselor->delete();
        return back()->with('ok', 'Counselor deleted.');
    }

    public function toggleCounselorStatus(PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $counselor->update(['status' => $counselor->status === 'active' ? 'disabled' : 'active']);
        return back()->with('ok', 'Counselor status updated.');
    }

    public function resetCounselorPassword(Request $r, PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $r->validate(['password' => 'required|min:6|confirmed']);
        $counselor->update(['password' => Hash::make($r->password)]);
        return back()->with('ok', 'Password reset successfully.');
    }

    public function assignCounselorToAdmin(Request $r, PortalUser $counselor)
    {
        abort_if($counselor->role !== 'counselor', 404);
        $r->validate([
            'portal_admin_id' => 'nullable|exists:student_portal.portal_users,id',
        ]);
        
        // Note: You'll need to add portal_admin_id to portal_users table
        // For now, we'll use a pivot table approach or add the column
        $counselor->update(['portal_admin_id' => $r->portal_admin_id]);
        
        $adminName = $r->portal_admin_id 
            ? PortalUser::find($r->portal_admin_id)->name 
            : 'None';
        
        return back()->with('ok', "Counselor assigned to {$adminName}.");
    }
}