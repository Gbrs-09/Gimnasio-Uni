@extends('layouts.app')

@section('title', 'Registrar Usuario')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-800 shadow-xl">
        <div class="border-b border-slate-700 px-6 py-5">
            <h1 class="text-xl font-bold text-white">Registrar usuario</h1>
            <p class="mt-1 text-sm text-gray-400">Completa los datos y selecciona las clases del usuario.</p>
        </div>

        @if ($errors->any())
            <div class="mx-6 mt-6 rounded-lg border border-red-700 bg-red-900/40 px-4 py-3 text-red-200" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('Users.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-300">
                        Nombre completo <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ej. Juan Pérez"
                        autocomplete="name"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-gray-300">
                        Correo electrónico <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Ej. usuario@gmail.com"
                        autocomplete="email"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="document" class="mb-1 block text-sm font-medium text-gray-300">
                        Documento <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="text"
                        id="document"
                        name="document"
                        value="{{ old('document') }}"
                        autocomplete="off"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('document')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-gray-300">
                        Contraseña <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingrese una contraseña"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('password')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-300">
                        Confirmar contraseña <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repita la contraseña"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="clases" class="mb-1 block text-sm font-medium text-gray-300">
                        Clases del gimnasio
                    </label>
                    <select
                        name="clases[]"
                        id="clases"
                        multiple
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white"
                    >
                        @forelse ($clases as $clase)
                            <option
                                value="{{ $clase->id }}"
                                @selected(in_array($clase->id, old('clases', [])))
                            >
                                {{ $clase->name }}
                            </option>
                        @empty
                            <option disabled>No hay clases disponibles</option>
                        @endforelse
                    </select>
                    <p class="mt-1 text-sm text-gray-400">Abre la lista para elegir una o varias clases.</p>
                    @error('clases')
                        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                    @error('clases.*')
                        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </fieldset>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-700 px-6 py-4">
                <a
                    href="{{ route('Users.index') }}"
                    class="rounded-md border border-slate-600 px-4 py-2 text-sm font-semibold text-gray-200 transition hover:bg-slate-700"
                >
                    Atrás
                </a>
                <button
                    type="submit"
                    class="rounded-md bg-yellow-400 px-4 py-2 text-sm font-bold text-slate-900 transition hover:bg-yellow-300"
                >
                    Registrar usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
