<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Power Gym') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!--estilo del selector de clases-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        .select2-container--default .select2-selection--multiple {
            min-height: 42px;
            border: 1px solid #475569;
            border-radius: 0.375rem;
            background-color: #0f172a;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            border: 1px solid #475569;
            background-color: #334155;
            color: #f3f4f6;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #f87171;
        }

        .select2-container--default .select2-search--inline .select2-search__field {
            color: #f3f4f6;
        }

        .select2-dropdown {
            border-color: #475569;
            background-color: #1e293b;
        }

        .select2-container--default .select2-results__option {
            color: #f3f4f6;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #facc15;
            color: #0f172a;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #334155;
            color: #facc15;
        }
    </style>

</head>


<body class="bg-slate-900 text-gray-100 font-sans antialiased min-h-screen">


    <!-- SIDEBAR -->
    @include('layouts.partials.sidebar')


    <!-- FONDO PARA MÓVILES -->
    <div id="sidebar-overlay"
        class="fixed inset-0 bg-black/60 z-30 hidden md:hidden"
        onclick="toggleSidebar()">
    </div>


    <!-- CONTENIDO PRINCIPAL -->
    <div id="main-content" class="min-h-screen md:ml-64 transition-all duration-300">


        <!-- NAVBAR SUPERIOR -->
        <nav class="h-20 bg-slate-800 border-b border-slate-700
            flex items-center justify-between px-6 shadow-md">


            <div class="flex items-center gap-4">

                <!-- BOTÓN SIDEBAR -->
                <button onclick="toggleSidebar()"
                    class="md:hidden text-gray-300 hover:text-yellow-400 text-xl">

                    <i class="fas fa-bars"></i>

                </button>


                <div>

                    <h2 class="text-lg font-bold text-white">
                        Panel de administración
                    </h2>

                    <p class="text-xs text-gray-400">
                        Bienvenido al sistema Power Gym
                    </p>

                </div>

            </div>


            <!-- USUARIO -->
            <div class="flex items-center gap-3">

                @if(Auth::user()->photo)

                    <img src="{{ asset('uploads/users/' . Auth::user()->photo) }}"
                        alt="Foto de perfil"
                        class="h-10 w-10 rounded-full object-cover border-2 border-yellow-400">

                @else

                    <div class="h-10 w-10 rounded-full bg-yellow-400
                        text-slate-900 flex items-center justify-center font-bold">

                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                    </div>

                @endif


                <span class="text-sm font-semibold text-gray-300 hidden sm:block">

                    {{ Auth::user()->name }}

                </span>

            </div>

        </nav>



        <!-- CONTENIDO DE CADA PÁGINA -->
        <main class="p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-144px)]">

            @yield('content')

        </main>



        <!-- FOOTER -->
        <footer class="bg-slate-800 border-t border-slate-700
            py-5 text-center text-xs text-gray-400">

            &copy; {{ date('Y') }} Power Gym Management System.

            Todos los derechos reservados.

        </footer>


    </div>



    <!-- JAVASCRIPT SIDEBAR -->
    <script>

        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');

            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');

            overlay.classList.toggle('hidden');

        }

    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function () {
            $('#clases').select2({
              placeholder: 'Selecciona una o varias clases',
              width: '100%',
              closeOnSelect: false
         });
       });
    </script>


</body>

</html>