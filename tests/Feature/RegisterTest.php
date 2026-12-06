<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a user with the required document', function () {
    $response = $this->post(route('register'), [
        'name' => 'Maria Gomez',
        'document' => '1234567890',
        'email' => 'maria@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/home');
    $this->assertDatabaseHas('users', [
        'name' => 'Maria Gomez',
        'document' => '1234567890',
        'email' => 'maria@example.com',
    ]);
});

it('returns a validation error when the document is missing', function () {
    $response = $this->from(route('register'))->post(route('register'), [
        'name' => 'Maria Gomez',
        'email' => 'maria@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors([
        'document' => 'El número de documento es obligatorio.',
    ]);
    $this->assertDatabaseMissing('users', [
        'email' => 'maria@example.com',
    ]);
});

it('rejects a document already used by another account', function () {
    User::factory()->create([
        'document' => '1234567890',
    ]);

    $response = $this->from(route('register'))->post(route('register'), [
        'name' => 'Maria Gomez',
        'document' => '1234567890',
        'email' => 'maria@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors([
        'document' => 'Este número de documento ya está registrado.',
    ]);
    $this->assertDatabaseMissing('users', [
        'email' => 'maria@example.com',
    ]);
});
