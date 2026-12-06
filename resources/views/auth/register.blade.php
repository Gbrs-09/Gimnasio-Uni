<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Power Gym</title>
    <!-- Tailwind CSS desde CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-gray-100 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center bg-slate-900 bg-cover bg-center relative py-12 px-4 sm:px-6 lg:px-8" 
         style="background-image: linear-gradient(rgba(15, 23, 42, 0.88), rgba(15, 23, 42, 0.88)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1200');">

        <div class="max-w-md w-full space-y-8 bg-slate-800/90 p-8 rounded-2xl shadow-2xl border border-slate-700 backdrop-blur-sm">
            
            <!-- Encabezado y Logo -->
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-400 text-slate-900 mb-3 shadow-lg shadow-yellow-400/20">
                    <!-- Icono de Mancuerna -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h2m0 0v12m0-12H3m2 12H3m16-12h2m-2 0v12m0-12h2m-2 12h2M7 8h10M7 16h10M7 8v8m10-8v8" />
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-white uppercase tracking-wider">
                    POWER <span class="text-yellow-400">GYM</span>
                </h2>
                <p class="mt-2 text-sm text-gray-400">
                    Crea tu cuenta para empezar a entrenar
                </p>
            </div>

            <!-- Formulario de Registro -->
            <form class="mt-8 space-y-4" action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">
                        Nombre Completo
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg border border-slate-700 focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 outline-none transition duration-200 placeholder-gray-500" 
                        placeholder="Tu Nombre y Apellido">
                    @error('name')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Documento -->
                <div>
                    <label for="document" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">
                        Número de documento
                    </label>
                    <input id="document" name="document" type="text" autocomplete="off" required
                        value="{{ old('document') }}"
                        class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg border border-slate-700 focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 outline-none transition duration-200 placeholder-gray-500"
                        placeholder="Tu número de documento">
                    @error('document')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">
                        Correo Electrónico
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg border border-slate-700 focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 outline-none transition duration-200 placeholder-gray-500" 
                        placeholder="tuemail@ejemplo.com">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">
                        Contraseña
                    </label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required 
                        class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg border border-slate-700 focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 outline-none transition duration-200 placeholder-gray-500" 
                        placeholder="••••••••">
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">
                        Confirmar Contraseña
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required 
                        class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg border border-slate-700 focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 outline-none transition duration-200 placeholder-gray-500" 
                        placeholder="••••••••">
                </div>

                <!-- Botón de Registro -->
                <div class="pt-2">
                    <button type="submit" 
                        class="w-full py-3 px-4 bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-bold uppercase tracking-wider rounded-lg shadow-lg hover:shadow-yellow-400/20 transition duration-200 transform active:scale-95">
                        Registrarse
                    </button>
                </div>
            </form>

            <!-- Enlace a Login -->
            <div class="text-center text-xs text-gray-400 mt-4">
                ¿Ya tienes una cuenta? 
                <a href="{{ route('login') }}" class="text-yellow-400 font-bold hover:underline">
                    Inicia sesión aquí
                </a>
            </div>

        </div>
    </div>

</body>
</html>