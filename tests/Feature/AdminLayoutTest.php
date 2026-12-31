<?php

use App\Enums\UserRole;
use App\Models\User;

test('guests cannot access the administrative layout', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('authorized organizers can view the administrative dashboard', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Panel administrativo')
        ->assertSee('Acciones rápidas')
        ->assertSee('Reservaciones')
        ->assertSee($user->name);
});

test('the dashboard renders without an active excursion', function () {
    $user = User::factory()->create([
        'role' => UserRole::Admin->value,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Sin excursión seleccionada')
        ->assertSee('Todavía no hay una excursión activa');
});

test('inactive organizers cannot access the administrative layout', function () {
    $user = User::factory()->create([
        'role' => UserRole::Organizer->value,
        'is_active' => false,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
