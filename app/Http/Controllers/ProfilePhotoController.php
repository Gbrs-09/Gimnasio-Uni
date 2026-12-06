<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProfilePhotoController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $request->file('photo')->store('profile-photos', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('No se pudo guardar la foto de perfil.');
        }

        $user = $request->user();
        $previousPhoto = $user->photo;

        $user->update(['photo' => $photoPath]);

        if (
            $previousPhoto !== null
            && str_starts_with($previousPhoto, 'profile-photos/')
            && ! Storage::disk('public')->delete($previousPhoto)
        ) {
            throw new RuntimeException('No se pudo eliminar la foto de perfil anterior.');
        }

        return to_route('home')->with('status', 'Foto de perfil actualizada correctamente.');
    }
}
