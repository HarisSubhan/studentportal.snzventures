<?php

namespace Webkul\Admin\Listeners;

use Webkul\User\Models\User;
use Webkul\StudentPortal\Models\PortalUser;

class PortalUserSync
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * @param  \Webkul\User\Models\User  $user
     * @return void
     */
    public function afterCreateOrUpdate(User $user)
    {
        try {
            // Ensure the role relationship is loaded
            $user->load('role');

            // Only sync users with counselor or portal-admin roles
            if (! in_array($user->role->name, ['Counselor', 'Portal Admin'])) {
                return;
            }

            // Map admin role names to portal role names
            $portalRole = match($user->role->name) {
                'Counselor' => 'counselor',
                'Portal Admin' => 'admin',
                default => null,
            };

            if (!$portalRole) {
                return;
            }

            // Find or create portal user
            $portalUser = PortalUser::where('email', $user->email)->first();

            if (!$portalUser) {
                // Create new portal user
                PortalUser::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => $user->password,
                    'role' => $portalRole,
                    'status' => 'active',
                ]);
            } else {
                // Update existing portal user
                $portalUser->update([
                    'name' => $user->name,
                    'role' => $portalRole,
                    'status' => 'active',
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Portal User Sync failed: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
                'user_email' => $user->email ?? null,
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}