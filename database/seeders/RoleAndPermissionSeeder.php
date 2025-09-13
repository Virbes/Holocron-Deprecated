<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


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
        $this->createSampleUsers();
    }

    private function createSampleUsers(): void
    {
        // Create Superadmin user
        $superadmin = User::create([
            'username' => 'Vader',
            'firstname' => 'Juve',
            'lastname' => 'Virbes',
            'email' => 'juve@holocron.com',
            'password' => Hash::make('holocron-vader-admin'),
            'gender' => 'male',

            'email_verified_at' => now(),
        ]);
        $superadmin->assignRole('superadmin');
      
        // Create Superadmin user
        $superadmin = User::create([
            'username' => 'Virbes',
            'firstname' => 'Francisco',
            'lastname' => 'Virbes',
            'email' => 'forces-mortal-modz@hotmail.com',
            'password' => Hash::make('nopoliceplease'),
            'gender' => 'male',

            'email_verified_at' => now(),
        ]);
        $superadmin->assignRole('superadmin');

        // Create Organizer user
        $organizer = User::create([
            'username' => 'Cassiopeia',
            'firstname' => 'Cassiopeia',
            'lastname' => 'Organizer',
            'email' => 'organizer@holocron.com',
            'password' => Hash::make('password'),

            'email_verified_at' => now(),
        ]);
        $organizer->assignRole('organizer');

        // Create Participant user
        $participant = User::create([
            'username' => 'Betelgeuse',
            'firstname' => 'Betelgeuse',
            'lastname' => 'Participant',
            'email' => 'participant@holocron.com',
            'password' => Hash::make('password'),
            
            'email_verified_at' => now(),
        ]);
        $participant->assignRole('participant');

        // Create user with multiple roles
        $multiRole = User::create([
            'username' => 'Leo',
            'firstname' => 'Leo',
            'lastname' => 'Role',
            'email' => 'multirole@holocron.com',
            'password' => Hash::make('password'),
            
            'email_verified_at' => now(),
        ]);
        $multiRole->assignRole(['organizer', 'participant']);
    }
}
