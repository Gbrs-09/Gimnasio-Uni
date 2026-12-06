<aside id="sidebar"
    class="fixed top-0 left-0 z-40 h-screen w-64 bg-slate-950 border-r border-slate-800
    transform -translate-x-full md:translate-x-0 transition-transform duration-300">

    <!-- LOGO -->
    <div class="h-20 flex items-center px-6 border-b border-slate-800">

        <div class="bg-yellow-400 text-slate-900 p-2.5 rounded-xl mr-3">
            <i class="fas fa-dumbbell text-xl"></i>
        </div>

        <div>
            <h1 class="text-xl font-black text-white tracking-wider">
                POWER <span class="text-yellow-400">GYM</span>
            </h1>

            <p class="text-xs text-gray-500 tracking-widest uppercase">
                Management System
            </p>
        </div>

    </div>


    <!-- INFORMACIÓN DEL USUARIO -->
    <div class="px-5 py-6 border-b border-slate-800">

        <div class="flex items-center gap-3">

            @if(Auth::user()->photo)

                <img src="{{ asset('uploads/users/' . Auth::user()->photo) }}"
                    alt="Foto de perfil"
                    class="w-12 h-12 rounded-full object-cover border-2 border-yellow-400">

            @else

                <div class="w-12 h-12 rounded-full bg-yellow-400 text-slate-900
                    flex items-center justify-center font-bold text-lg">

                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                </div>

            @endif

            <div class="overflow-hidden">

                <p class="text-white font-bold text-sm truncate">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-yellow-400 text-xs">
                    Usuario activo
                </p>

            </div>

        </div>

    </div>


    <!-- MENÚ -->
    <div class="px-4 py-6">

        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest px-3 mb-4">
            Menú principal
        </p>

        <nav class="space-y-2">

            <!-- DASHBOARD -->
            <a href="{{ route('home') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                {{ request()->routeIs('home')
                    ? 'bg-yellow-400 text-slate-900 font-bold shadow-lg shadow-yellow-400/10'
                    : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fas fa-home w-5 text-center"></i>

                <span class="text-sm">Dashboard</span>

            </a>


            <!-- USUARIOS -->
            @if(\Illuminate\Support\Facades\Route::has('Users.index'))

                <a href="{{ route('Users.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('Users.*')
                        ? 'bg-yellow-400 text-slate-900 font-bold shadow-lg shadow-yellow-400/10'
                        : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">

                    <i class="fas fa-users w-5 text-center"></i>

                    <span class="text-sm">Usuarios</span>

                </a>

            @endif


            <!-- CLASES -->
            @if(\Illuminate\Support\Facades\Route::has('Classes.index'))

                <a href="{{ route('Classes.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('Classes.*')
                        ? 'bg-yellow-400 text-slate-900 font-bold shadow-lg shadow-yellow-400/10'
                        : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">

                    <i class="fas fa-dumbbell w-5 text-center"></i>

                    <span class="text-sm">Clases</span>

                </a>

            @endif


            <!-- CONFIGURACIÓN -->
            <span
                class="flex items-center gap-3 px-4 py-3 rounded-xl
                text-gray-600 cursor-not-allowed"
                title="Módulo pendiente de implementar">

                <i class="fas fa-cog w-5 text-center"></i>

                <span class="text-sm">Configuración</span>

                <span class="ml-auto text-xs">Pronto</span>

            </span>

        </nav>

    </div>


    <!-- CERRAR SESIÓN -->
    <div class="absolute bottom-0 left-0 w-full p-4 border-t border-slate-800">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">

                <i class="fas fa-sign-out-alt w-5 text-center"></i>

                <span class="text-sm font-semibold">
                    Cerrar sesión
                </span>

            </button>

        </form>

    </div>

</aside>