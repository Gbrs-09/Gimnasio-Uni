<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario - {{ $user->name }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Mensaje de éxito si viene de actualizar --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Detalles del Usuario</h3>
                        <a href="{{ route('Users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                            Editar Usuario
                        </a>
                    </div>
                    
                    <div class="card-body">
                        {{-- Información Básica del Usuario --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="text-muted mb-1">Nombre Completo:</p>
                                <h5>{{ $user->name }}</h5>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted mb-1">Correo Electrónico:</p>
                                <h5>{{ $user->email }}</h5>
                            </div>
                        </div>

                        @if(isset($user->role))
                            <div class="mb-4">
                                <p class="text-muted mb-1">Rol / Tipo de Usuario:</p>
                                <span class="badge bg-info text-dark fs-6">{{ ucfirst($user->role) }}</span>
                            </div>
                        @endif

                        <hr>

                        {{-- Sección de Clases Asignadas (Relación Many-to-Many) --}}
                        <h4 class="mb-3">Clases Inscritas</h4>

                        @if($user->clases->count() > 0)
                            <div class="list-group mb-4">
                                @foreach($user->clases as $clase)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <!-- Cambia 'nombre' por el nombre exacto de la columna en tu tabla classes (ej. 'name' o 'nombre') -->
                                            <h6 class="mb-0 font-weight-bold">{{ $clase->nombre ?? $clase->name }}</h6>
                                            @if(isset($clase->descripcion))
                                                <small class="text-muted">{{ $clase->descripcion }}</small>
                                            @endif
                                        </div>
                                        <span class="badge bg-success rounded-pill">Inscrito</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-secondary text-center my-3" role="alert">
                                Este usuario no está inscrito en ninguna clase actualmente.
                            </div>
                        @endif

                    </div>

                    <div class="card-footer bg-light">
                        <a href="{{ route('Users.index') }}" class="btn btn-secondary">
                            &larr; Volver a la Lista de Usuarios
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional, para descartar alertas) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>