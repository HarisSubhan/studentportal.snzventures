<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\PortalUser;
use Webkul\User\Models\User;
use Webkul\Lead\Models\Lead;
use Webkul\Lead\Repositories\PipelineRepository;
use Webkul\Contact\Repositories\PersonRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected PipelineRepository $pipelineRepository,
        protected PersonRepository $personRepository
    ) {
    }

    public function showLogin()  { return view('portal::auth.login'); }
    public function showSignup() { return view('portal::auth.signup'); }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        
        // First try to authenticate as portal user
        if (Auth::guard('portal')->attempt($data, $r->boolean('remember'))) {
            $r->session()->regenerate();
            return redirect($this->home(Auth::guard('portal')->user()));
        }
        
        // If portal auth fails, check if this is an Admin user with counselor or portal-admin role
        $adminUser = User::where('email', $data['email'])->first();
        
        if ($adminUser && Hash::check($data['password'], $adminUser->password)) {
            $roleName = $adminUser->role->name ?? '';
            
            // Only allow counselor and portal-admin roles from Admin panel
            if (in_array($roleName, ['Counselor', 'Portal Admin'])) {
                // Map Admin role to Portal role
                $portalRole = $roleName === 'Counselor' ? 'counselor' : 'admin';
                
                // Create or get portal user for this admin user
                $portalUser = PortalUser::where('email', $adminUser->email)->first();
                
                if (! $portalUser) {
                    $portalUser = PortalUser::create([
                        'name' => $adminUser->name,
                        'email' => $adminUser->email,
                        'password' => $adminUser->password,
                        'role' => $portalRole,
                        'status' => 'active',
                    ]);
                }
                
                // Login as portal user
                Auth::guard('portal')->login($portalUser, $r->boolean('remember'));
                $r->session()->regenerate();
                
                return redirect($this->home($portalUser));
            }
        }
        
        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

    public function signup(Request $r)
    {
        $data = $r->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|unique:portal_users,email',
            'phone'    => 'nullable|string|max:30',
            'password' => 'required|min:6|confirmed',
        ]);
        $data['role'] = 'student';
        $user = PortalUser::create($data);

        // Also create user in student portal database
        try {
            \DB::connection('student_portal')->table('users')->insert([
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->password,
                'role' => 'student',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to create student portal user: ' . $e->getMessage());
        }

        // Create a lead in the CRM system for the new student
        try {
            $pipeline = $this->pipelineRepository->getDefaultPipeline();
            
            if ($pipeline) {
                $stage = $pipeline->stages()->first();
                
                // Create a person record for the student
                $person = $this->personRepository->create([
                    'entity_type' => 'persons',
                    'name' => $user->name,
                    'emails' => [
                        ['value' => $user->email, 'label' => 'Email']
                    ],
                    'contact_numbers' => $user->phone ? [
                        ['value' => $user->phone, 'label' => 'Phone']
                    ] : [],
                ]);
                
                Lead::create([
                    'title' => $user->name . ' - New Student Lead',
                    'description' => 'Student registered through portal. Email: ' . $user->email,
                    'person_id' => $person->id,
                    'lead_pipeline_id' => $pipeline->id,
                    'lead_pipeline_stage_id' => $stage ? $stage->id : null,
                    'status' => 1,
                ]);
            }
        } catch (\Exception $e) {
            // Log error but don't block signup if lead creation fails
            \Log::error('Failed to create lead for new student: ' . $e->getMessage());
        }

        Auth::guard('portal')->login($user);
        return redirect()->route('consent.show');
    }

    public function logout(Request $r)
    {
        Auth::guard('portal')->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function home(PortalUser $u): string
    {
        return match ($u->role) {
            'super_admin' => route('super-admin.dashboard'),
            'admin'       => route('portal-admin.dashboard'),
            'counselor'   => route('counselor.dashboard'),
            default       => $u->consent_accepted_at ? route('student.dashboard') : route('consent.show'),
        };
    }
}
