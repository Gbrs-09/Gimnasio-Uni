<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('an authenticated user can upload and see their profile photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('profile.photo.update'), [
        'photo' => UploadedFile::fake()->image('perfil.jpg'),
    ]);

    $response->assertRedirect(route('home'));
    $response->assertSessionHas('status', 'Foto de perfil actualizada correctamente.');

    $user->refresh();

    expect($user->photo)->toStartWith('profile-photos/');
    Storage::disk('public')->assertExists($user->photo);

    $this->actingAs($user)->get(route('home'))
        ->assertOk()
        ->assertSee('storage/'.$user->photo);
});

test('a user cannot upload a non-image as their profile photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $response = $this->actingAs($user)->from(route('home'))->post(route('profile.photo.update'), [
        'photo' => UploadedFile::fake()->create('documento.txt', 10, 'text/plain'),
    ]);

    $response->assertRedirect(route('home'));
    $response->assertSessionHasErrors('photo');

    expect($user->fresh()->photo)->toBeNull();
    expect(Storage::disk('public')->allFiles('profile-photos'))->toBeEmpty();
});

test('uploading a new profile photo replaces the previous one', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $previousPhoto = UploadedFile::fake()->image('anterior.jpg')->store('profile-photos', 'public');
    $user->update(['photo' => $previousPhoto]);

    $this->actingAs($user)->post(route('profile.photo.update'), [
        'photo' => UploadedFile::fake()->image('nueva.jpg'),
    ])->assertRedirect(route('home'));

    $user->refresh();

    expect($user->photo)->not->toBe($previousPhoto);
    Storage::disk('public')->assertMissing($previousPhoto);
    Storage::disk('public')->assertExists($user->photo);
});

test('a guest must sign in before uploading a profile photo', function () {
    $response = $this->post(route('profile.photo.update'), [
        'photo' => UploadedFile::fake()->image('perfil.jpg'),
    ]);

    $response->assertRedirect(route('login'));
});
