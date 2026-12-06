@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    @if (session('status'))
        <div role="status" class="mb-6 rounded-lg border border-green-700 bg-green-900/40 px-4 py-3 text-sm text-green-200">
            {{ session('status') }}
        </div>
    @endif

    <!-- Mensaje de Bienvenida -->
    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl mb-8 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white uppercase tracking-wider">
                ¡Bienvenido de nuevo, <span class="text-yellow-400">{{ Auth::user()->name }}</span>!
            </h1>
            <p class="text-sm text-gray-400 mt-1">
                Panel de gestión del gimnasio. Aquí tienes el resumen general de hoy.
            </p>
        </div>

        <span class="hidden sm:inline-block px-4 py-2 bg-slate-900 text-yellow-400 rounded-xl font-bold border border-slate-700 text-xs tracking-wider">
            SISTEMA ACTIVO
        </span>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Tarjeta 1: Clases -->
        <div class="bg-slate-800/80 p-6 rounded-2xl border border-slate-700 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Clases Activas</span>
                <div class="p-2 bg-yellow-400/10 text-yellow-400 rounded-lg">
                    🥊
    </span>
           </div>
            </div>
            <p class="text-3xl font-extrabold text-white">8</p>
            <p class="text-xs text-gray-400 mt-2">Spinning, Crossfit, Yoga y más</p>
        </div>

        <!-- Tarjeta 2: Membresías -->
        <div class="bg-slate-800/80 p-6 rounded-2xl border border-slate-700 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Membresías Vigentes</span>
                <div class="p-2 bg-green-400/10 text-green-400 rounded-lg">
                    💳
                </div>
            </div>
            <p class="text-3xl font-extrabold text-white">124</p>
            <p class="text-xs text-gray-400 mt-2">Usuarios con pase activo</p>
        </div>

        <!-- Tarjeta 3: Asistencias -->
        <div class="bg-slate-800/80 p-6 rounded-2xl border border-slate-700 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Asistencias Hoy</span>
                <div class="p-2 bg-blue-400/10 text-blue-400 rounded-lg">
                    🏋️‍♂️
                </div>
            </div>
            <p class="text-3xl font-extrabold text-white">45</p>
            <p class="text-xs text-gray-400 mt-2">Ingresos registrados</p>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl">
        <h2 class="text-lg font-bold text-white mb-4 uppercase tracking-wider">Módulos del Sistema</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <a href="#" class="p-4 bg-slate-900 hover:bg-slate-700/60 rounded-xl border border-slate-700 transition duration-200 text-center block group">
                <span class="text-2xl block mb-2">👥</span>
                <span class="text-sm font-bold text-white group-hover:text-yellow-400">Clientes</span>
            </a>
            <a href="#" class="p-4 bg-slate-900 hover:bg-slate-700/60 rounded-xl border border-slate-700 transition duration-200 text-center block group">
                <span class="text-2xl block mb-2">📅</span>
                <span class="text-sm font-bold text-white group-hover:text-yellow-400">Clases</span>
            </a>
            <a href="#" class="p-4 bg-slate-900 hover:bg-slate-700/60 rounded-xl border border-slate-700 transition duration-200 text-center block group">
                <span class="text-2xl block mb-2">🏷️</span>
                <span class="text-sm font-bold text-white group-hover:text-yellow-400">Membresías</span>
            </a>
            <a href="#" class="p-4 bg-slate-900 hover:bg-slate-700/60 rounded-xl border border-slate-700 transition duration-200 text-center block group">
                <span class="text-2xl block mb-2">⚙️</span>
                <span class="text-sm font-bold text-white group-hover:text-yellow-400">Configuración</span>
            </a>
        </div>
    </div>

</div>
@endsection