<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public registration is disabled', function () {
    $this->get('/register')
        ->assertNotFound();

    $this->post('/register', [])
        ->assertNotFound();
});

test('guests cannot access the dashboard', function () {
    $this->get('/dashboard')
        ->assertRedirect(route('login'));
});

test('an active organizer can access the dashboard', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();
});

test('an active administrator can access the dashboard', function () {
    $user = User::factory()->create([
        'role' => UserRole::Admin->value,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();
});

test('an active organizer can log in', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => true,
        'password' => 'TestPassword2027!',
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'TestPassword2027!',
    ])->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

test('an inactive organizer cannot log in', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => false,
        'password' => 'TestPassword2027!',
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'TestPassword2027!',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a suspended organizer loses access', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $user->is_active = false;
    $user->save();

    $this->get('/dashboard')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
