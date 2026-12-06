<?php

use App\Models\Classes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('renders the edit form with readable fields and assigned classes selected', function () {
    $viewer = User::factory()->create();
    $user = User::factory()->create(['name' => 'Usuario de prueba']);
    $assignedClass = Classes::factory()->create(['name' => 'Yoga']);
    $availableClass = Classes::factory()->create(['name' => 'Pilates']);
    $user->clases()->attach($assignedClass->id, ['day_input' => now()]);

    $this->actingAs($viewer)
        ->get(route('Users.edit', $user))
        ->assertSee(route('Users.update', $user), false)
        ->assertSee('Editar usuario')
        ->assertSee('name="name"', false)
        ->assertSee('bg-slate-900', false)
        ->assertSee('text-white', false)
        ->assertSee('<select', false)
        ->assertSee('name="clases[]"', false)
        ->assertSee('id="clases"', false)
        ->assertSee('multiple', false)
        ->assertSee('<option value="'.$assignedClass->id.'" selected>', false)
        ->assertSee('<option value="'.$availableClass->id.'"', false)
        ->assertDontSee('<option value="'.$availableClass->id.'" selected>', false)
        ->assertDontSee('type="checkbox"', false)
        ->assertSee('Yoga')
        ->assertSee('Pilates');
});

it('renders the registration form with visible fields and class options', function () {
    $user = User::factory()->create();
    $class = Classes::factory()->create(['name' => 'Yoga']);

    $this->actingAs($user)
        ->get(route('Users.create'))
        ->assertSee('Registrar usuario')
        ->assertSee('<select', false)
        ->assertSee('name="clases[]"', false)
        ->assertSee('id="clases"', false)
        ->assertSee('multiple', false)
        ->assertSee('name="document"', false)
        ->assertSee('value="'.$class->id.'"', false)
        ->assertSee('Yoga')
        ->assertDontSee('type="checkbox"', false)
        ->assertSee('bg-slate-900', false)
        ->assertSee('text-white', false)
        ->assertDontSee('```');
});

it('creates a user with a default role and selected classes', function () {
    $class = Classes::factory()->create();

    $this->travelTo(Carbon::parse('2026-12-04 12:00:00'));

    $this->actingAs(User::factory()->create())
        ->post(route('Users.store'), [
            'name' => 'Nuevo usuario',
            'email' => 'nuevo@example.com',
            'document' => 'DOC-1001',
            'password' => 'password123',
            'clases' => [$class->id],
        ])
        ->assertRedirect(route('Users.index'))
        ->assertSessionHas('success', 'El usuario se registró exitosamente.');

    $user = User::where('email', 'nuevo@example.com')->firstOrFail();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'document' => 'DOC-1001',
        'role' => 'member',
    ]);

    $this->assertDatabaseHas('class_user', [
        'user_id' => $user->id,
        'class_id' => $class->id,
        'day_input' => '2026-12-04 12:00:00',
    ]);
});

it('shows active and inactive users with distinct status button styles', function () {
    $viewer = User::factory()->create();
    User::factory()->create(['name' => 'Usuario activo', 'is_active' => true]);
    User::factory()->create(['name' => 'Usuario inactivo', 'is_active' => false]);

    $this->actingAs($viewer)
        ->get(route('Users.index'))
        ->assertSee('Activo')
        ->assertSee('Inactivo')
        ->assertSee('bg-green-600')
        ->assertSee('bg-slate-600');
});

it('renders user actions in a single non-wrapping row', function () {
    $viewer = User::factory()->create();
    $user = User::factory()->create(['name' => 'Usuario de prueba']);

    $this->actingAs($viewer)
        ->get(route('Users.index'))
        ->assertSee('action-buttons inline-flex min-w-max items-center justify-center gap-2', false)
        ->assertSee('whitespace-nowrap text-center', false)
        ->assertSee('overflow-x-auto', false)
        ->assertSee(route('Users.show', $user), false)
        ->assertSee(route('Users.export.single.pdf', $user), false)
        ->assertSee(route('Users.export.single.excel', $user), false)
        ->assertSee(route('Users.edit', $user), false)
        ->assertSee(route('Users.destroy', $user), false);
});

it('updates user details and redirects to the users list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('Users.update', $user), [
            'name' => 'Nombre actualizado',
            'email' => $user->email,
        ])
        ->assertRedirect(route('Users.index'));

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Nombre actualizado',
        'email' => $user->email,
    ]);
});

it('deletes a user and their class registrations', function () {
    $user = User::factory()->create();
    $class = Classes::factory()->create();
    $user->clases()->attach($class->id, ['day_input' => now()]);

    $this->actingAs(User::factory()->create())
        ->delete(route('Users.destroy', $user))
        ->assertRedirect(route('Users.index'))
        ->assertSessionHas('success', 'Usuario eliminado exitosamente.');

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('class_user', [
        'user_id' => $user->id,
        'class_id' => $class->id,
    ]);
});

it('requires authentication to delete a user', function () {
    $user = User::factory()->create();

    $this->delete(route('Users.destroy', $user))
        ->assertRedirect(route('login'));
});

it('registers new classes with an entry date and preserves existing registration dates', function () {
    $user = User::factory()->create();
    $existingClass = Classes::factory()->create();
    $newClass = Classes::factory()->create();
    $originalEntryDate = '2026-11-30 10:00:00';

    DB::table('class_user')->insert([
        'user_id' => $user->id,
        'class_id' => $existingClass->id,
        'day_input' => $originalEntryDate,
        'status' => 'confirmed',
        'created_at' => $originalEntryDate,
        'updated_at' => $originalEntryDate,
    ]);

    $this->travelTo(Carbon::parse('2026-12-04 12:00:00'));

    $this->actingAs($user)
        ->put(route('Users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'clases' => [$existingClass->id, $newClass->id],
        ])
        ->assertRedirect(route('Users.index'));

    $this->assertDatabaseHas('class_user', [
        'user_id' => $user->id,
        'class_id' => $existingClass->id,
        'day_input' => $originalEntryDate,
    ]);

    $this->assertDatabaseHas('class_user', [
        'user_id' => $user->id,
        'class_id' => $newClass->id,
        'day_input' => '2026-12-04 12:00:00',
    ]);
});

it('deactivates an active user and persists the new status', function () {
    $user = User::factory()->create(['is_active' => true]);

    $this->actingAs($user)
        ->from(route('Users.index'))
        ->patch(route('Users.toggleStatus', $user))
        ->assertRedirect(route('Users.index'))
        ->assertSessionHas('success', 'El usuario fue desactivado exitosamente.');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'is_active' => false,
    ]);
});

it('activates an inactive user and persists the new status', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->actingAs($user)
        ->from(route('Users.index'))
        ->patch(route('Users.toggleStatus', $user))
        ->assertRedirect(route('Users.index'))
        ->assertSessionHas('success', 'El usuario fue activado exitosamente.');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'is_active' => true,
    ]);
});

it('requires authentication to toggle a user status', function () {
    $user = User::factory()->create();

    $this->patch(route('Users.toggleStatus', $user))
        ->assertRedirect(route('login'));
});
