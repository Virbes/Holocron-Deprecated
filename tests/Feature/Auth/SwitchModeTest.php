<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('superadmin can switch to admin organizer and participant modes', function () {
    Role::create(['name' => 'superadmin']);

    $user = User::factory()->create();
    $user->assignRole('superadmin');

    $this->actingAs($user)
        ->post(route('role.switch'), ['role' => 'participant'])
        ->assertRedirect(route('participant.home'));

    expect($user->fresh()->current_role)->toBe('participant');

    $this->actingAs($user)
        ->post(route('role.switch'), ['role' => 'organizer'])
        ->assertRedirect(route('organizer.home'));

    expect($user->fresh()->current_role)->toBe('organizer');

    $this->actingAs($user)
        ->post(route('role.switch'), ['role' => 'admin'])
        ->assertRedirect(route('admin.dashboard'));

    expect($user->fresh()->current_role)->toBe('superadmin');
});

test('non superadmin cannot switch to another mode', function () {
    Role::create(['name' => 'participant']);

    $user = User::factory()->create();
    $user->assignRole('participant');

    $this->actingAs($user)
        ->post(route('role.switch'), ['role' => 'organizer'])
        ->assertRedirect();

    expect($user->fresh()->current_role)->not->toBe('organizer');
});
