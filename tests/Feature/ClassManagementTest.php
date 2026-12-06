<?php

use App\Models\Classes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the class creation form with readable dark inputs', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('Classes.create'))
        ->assertSee('Crear clase')
        ->assertSee('name="name"', false)
        ->assertSee('bg-slate-900', false)
        ->assertSee('text-white', false);
});

it('creates a class with the values from the creation form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('Classes.store'), [
            'name' => 'Pilates para principiantes',
            'description' => 'Rutina de movilidad',
            'duration_minutes' => 60,
            'capacity' => 18,
        ])
        ->assertRedirect(route('Classes.index'))
        ->assertSessionHas('success', 'La clase se creó exitosamente.');

    $this->assertDatabaseHas('classes', [
        'name' => 'Pilates para principiantes',
        'description' => 'Rutina de movilidad',
        'duration_minutes' => 60,
        'capacity' => 18,
        'is_active' => true,
    ]);
});

it('shows a class from its eye action in the class list', function () {
    $class = Classes::factory()->create(['name' => 'Yoga de prueba']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('Classes.index'))
        ->assertSee(route('Classes.show', $class), false)
        ->assertSee('action-buttons inline-flex min-w-max items-center justify-center gap-2', false)
        ->assertSee('whitespace-nowrap text-center', false)
        ->assertSee('overflow-x-auto', false)
        ->assertSee(route('Classes.export.single.pdf', $class), false)
        ->assertSee(route('Classes.export.single.excel', $class), false)
        ->assertSee(route('Classes.edit', $class), false)
        ->assertSee(route('Classes.destroy', $class), false)
        ->assertSee('fas fa-eye', false);

    $this->actingAs($user)
        ->get(route('Classes.show', $class))
        ->assertSee('Yoga de prueba')
        ->assertSee('Duración')
        ->assertSee('Capacidad');
});

it('renders the class edit form with the correct routes and status options', function () {
    $class = Classes::factory()->create(['is_active' => true]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('Classes.edit', $class))
        ->assertSee(route('Classes.update', $class), false)
        ->assertSee('main-content')
        ->assertSee('bg-slate-900')
        ->assertSee('Activa')
        ->assertSee('Inactiva');
});

it('renders the status toggle on the class list', function () {
    $class = Classes::factory()->create(['is_active' => true]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('Classes.index'))
        ->assertSee(route('Classes.toggleStatus', $class), false)
        ->assertSee('bg-green-600')
        ->assertSee('Activa');
});

it('updates class details and deactivates the class', function () {
    $class = Classes::factory()->create(['is_active' => true]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('Classes.update', $class), [
            'name' => 'Yoga actualizada',
            'description' => 'Clase con nuevo horario',
            'duration_minutes' => 60,
            'capacity' => 18,
            'is_active' => '0',
        ])
        ->assertRedirect(route('Classes.index'));

    $this->assertDatabaseHas('classes', [
        'id' => $class->id,
        'name' => 'Yoga actualizada',
        'description' => 'Clase con nuevo horario',
        'duration_minutes' => 60,
        'capacity' => 18,
        'is_active' => false,
    ]);
});

it('deletes a class and its registrations', function () {
    $class = Classes::factory()->create();
    $registeredUser = User::factory()->create();
    $admin = User::factory()->create();
    $registeredUser->clases()->attach($class->id, ['day_input' => now()]);

    $this->actingAs($admin)
        ->delete(route('Classes.destroy', $class))
        ->assertRedirect(route('Classes.index'))
        ->assertSessionHas('success', 'Clase eliminada exitosamente.');

    $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    $this->assertDatabaseMissing('class_user', [
        'class_id' => $class->id,
        'user_id' => $registeredUser->id,
    ]);
});

it('requires authentication to delete a class', function () {
    $class = Classes::factory()->create();

    $this->delete(route('Classes.destroy', $class))
        ->assertRedirect(route('login'));
});

it('activates an inactive class through the edit form', function () {
    $class = Classes::factory()->create(['is_active' => false]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('Classes.update', $class), [
            'name' => $class->name,
            'duration_minutes' => $class->duration_minutes,
            'capacity' => $class->capacity,
            'is_active' => '1',
        ])
        ->assertRedirect(route('Classes.index'));

    $this->assertDatabaseHas('classes', [
        'id' => $class->id,
        'is_active' => true,
    ]);
});

it('deactivates an active class from its status button', function () {
    $class = Classes::factory()->create(['is_active' => true]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('Classes.index'))
        ->patch(route('Classes.toggleStatus', $class))
        ->assertRedirect(route('Classes.index'))
        ->assertSessionHas('success', 'La clase fue desactivada exitosamente.');

    $this->assertDatabaseHas('classes', [
        'id' => $class->id,
        'is_active' => false,
    ]);
});

it('activates an inactive class from its status button', function () {
    $class = Classes::factory()->create(['is_active' => false]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('Classes.index'))
        ->patch(route('Classes.toggleStatus', $class))
        ->assertRedirect(route('Classes.index'))
        ->assertSessionHas('success', 'La clase fue activada exitosamente.');

    $this->assertDatabaseHas('classes', [
        'id' => $class->id,
        'is_active' => true,
    ]);
});

it('requires authentication to toggle a class status', function () {
    $class = Classes::factory()->create();

    $this->patch(route('Classes.toggleStatus', $class))
        ->assertRedirect(route('login'));
});
