@extends('layouts.app')

@section('title', 'Crear Clase')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-800 shadow-xl">
        <div class="border-b border-slate-700 px-6 py-5">
            <h1 class="text-xl font-bold text-white">Crear clase</h1>
            <p class="mt-1 text-sm text-gray-400">Completa la información de la nueva clase.</p>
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

        <form method="POST" action="{{ route('Classes.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-300">
                        Nombre de la clase <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ej. Spinning, Crossfit, Yoga"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="capacity" class="mb-1 block text-sm font-medium text-gray-300">
                        Capacidad (cupos) <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="number"
                        id="capacity"
                        name="capacity"
                        min="1"
                        value="{{ old('capacity') }}"
                        placeholder="Ej. 20"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('capacity')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duration_minutes" class="mb-1 block text-sm font-medium text-gray-300">
                        Duración (minutos) <span class="text-red-400">(*)</span>
                    </label>
                    <input
                        type="number"
                        id="duration_minutes"
                        name="duration_minutes"
                        min="1"
                        value="{{ old('duration_minutes') }}"
                        placeholder="Ej. 45 o 60"
                        required
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    @error('duration_minutes')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-300">
                        Descripción
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Breve descripción de la rutina"
                        class="w-full rounded-md border border-slate-600 bg-slate-900 px-3 py-2 text-white placeholder-gray-500 focus:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <input type="hidden" name="is_active" value="1">

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-700 px-6 py-4">
                <a
                    href="{{ route('Classes.index') }}"
                    class="rounded-md border border-slate-600 px-4 py-2 text-sm font-semibold text-gray-200 transition hover:bg-slate-700"
                >
                    Atrás
                </a>
                <button
                    type="submit"
                    class="rounded-md bg-yellow-400 px-4 py-2 text-sm font-bold text-slate-900 transition hover:bg-yellow-300"
                >
                    Registrar clase
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
