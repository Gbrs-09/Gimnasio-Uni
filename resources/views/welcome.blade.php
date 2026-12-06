<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Power Gym</title>
    <!-- Tailwind CSS desde CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-gray-100 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center bg-slate-900 bg-cover bg-center relative py-12 px-4 sm:px-6 lg:px-8" 
         style="background-image: linear-gradient(rgba(15, 23, 42, 0.88), rgba(15, 23, 42, 0.88)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1200');">

        <div class="max-w-md w-full space-y-8 bg-slate-800/90 p-8 rounded-2xl shadow-2xl border border-slate-700 backdrop-blur-sm text-center">
            
            <!-- Logo e Identidad -->
            <div>
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-yellow-400 text-slate-900 mb-4 shadow-lg shadow-yellow-400/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h2m0 0v12m0-12H3m2 12H3m16-12h2m-2 0v12m0-12h2m-2 12h2M7 8h10M7 16h10M7 8v8m10-8v8" />
                    </svg>
                </div>
                <h1 class="text-4xl font-black text-white tracking-wider uppercase">
                    POWER <span class="text-yellow-400">GYM</span>
                </h1>
                <p class="mt-2 text-sm text-gray-300">
                    Bienvenido a tu centro de entrenamiento. Elige una opción para continuar.
                </p>
            </div>

            <!-- Botones de Acción -->
            <div class="space-y-4 pt-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" 
                           class="w-full flex items-center justify-center py-3 px-4 bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-extrabold uppercase tracking-wider rounded-xl shadow-lg transition duration-200">
                            Ir al Panel Principal
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="w-full flex items-center justify-center py-3.5 px-4 bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-extrabold uppercase tracking-wider rounded-xl shadow-lg hover:shadow-yellow-400/20 transition duration-200 transform active:scale-95">
                            🔑 Iniciar Sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="w-full flex items-center justify-center py-3.5 px-4 bg-slate-700 hover:bg-slate-600 text-white font-bold uppercase tracking-wider rounded-xl border border-slate-600 transition duration-200 transform active:scale-95">
                                📝 Registrarse
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            <div class="pt-4 border-t border-slate-700/60">
                <p class="text-xs text-gray-400">¿Problemas para acceder? Contacta con administración</p>
            </div>

        </div>
    </div>

</body>
</html>