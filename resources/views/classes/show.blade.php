@extends('layouts.app')

@section('title', 'Detalles de la clase')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-800 shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-700 px-6 py-5">
            <div>
                <h1 class="text-xl font-bold text-white">{{ $clase->name }}</h1>
                <p class="mt-1 text-sm text-gray-400">Detalles de la clase del gimnasio</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-semibold text-white {{ $clase->is_active ? 'bg-green-600' : 'bg-slate-600' }}">
                {{ $clase->is_active ? 'Activa' : 'Inactiva' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-400">Duración</dt>
                <dd class="mt-1 text-base text-white">{{ $clase->duration_minutes }} minutos</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-400">Capacidad</dt>
                <dd class="mt-1 text-base text-white">{{ $clase->capacity ?? 'Sin límite definido' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-400">Descripción</dt>
                <dd class="mt-1 whitespace-pre-line text-base text-white">{{ $clase->description ?: 'Sin descripción.' }}</dd>
            </div>
        </dl>

        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-700 px-6 py-4">
            <a
                href="{{ route('Classes.index') }}"
                class="rounded-md border border-slate-600 px-4 py-2 text-sm font-semibold text-gray-200 transition hover:bg-slate-700"
            >
                Volver a clases
            </a>
            <a
                href="{{ route('Classes.edit', $clase) }}"
                class="rounded-md bg-yellow-400 px-4 py-2 text-sm font-bold text-slate-900 transition hover:bg-yellow-300"
            >
                Editar clase
            </a>
        </div>
    </div>
</div>
@endsection
