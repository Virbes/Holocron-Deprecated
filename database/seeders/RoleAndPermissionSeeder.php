<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Shared\Models\User;


class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for Superadmin
        $adminPermissions = [
            'manage users',
            'manage roles',
            'manage permissions',
            'manage all events',
            'manage system settings',
            'view admin dashboard',
            'delete any content',
        ];

        // Create permissions for Organizer
        $organizerPermissions = [
            'create events',
            'edit own events',
            'delete own events',
            'manage event participants',
            'view organizer dashboard',
            'export event data',
        ];

        // Create permissions for Participant
        $participantPermissions = [
            'register for events',
            'view own registrations',
            'edit own profile',
            'view participant dashboard',
            'cancel own registrations',
        ];

        // Create all permissions
        $allPermissions = array_merge($adminPermissions, $organizerPermissions, $participantPermissions);

        foreach ($allPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superadminRole = Role::create(['name' => 'superadmin']);
        $superadminRole->givePermissionTo($adminPermissions);
        $superadminRole->givePermissionTo($organizerPermissions); // Superadmin can do everything
        $superadminRole->givePermissionTo($participantPermissions);

        $organizerRole = Role::create(['name' => 'organizer']);
        $organizerRole->givePermissionTo($organizerPermissions);
        $organizerRole->givePermissionTo($participantPermissions); // Organizers can also participate

        $participantRole = Role::create(['name' => 'participant']);
        $participantRole->givePermissionTo($participantPermissions);

        // Create sample users with roles
        $this->attachRolesToUsers();
    }

    private function attachRolesToUsers(): void
    {
        $juve = User::where('email', 'juve@holocron.com')->first();
        $juve->assignRole('superadmin');
      
        $francisco = User::where('email', 'francisco.virbes@holocron.com')->first();
        $francisco->assignRole('superadmin');

        $organizer = User::where('email', 'organizer@holocron.com')->first();
        $organizer->assignRole('organizer');

        $participant = User::where('email', 'participant@holocron.com')->first();
        $participant->assignRole('participant');

        $multiRole = User::where('email', 'multirole@holocron.com')->first();
        $multiRole->assignRole(['organizer', 'participant']);
    }
}
