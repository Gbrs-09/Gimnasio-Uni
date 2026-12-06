<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clase {{ $class->id }}</title>
    <style>
        @page { margin: 32px; }
        body { color: #1e293b; font-family: "DejaVu Sans", sans-serif; font-size: 11px; }
        h1 { color: #0f172a; font-size: 21px; margin-bottom: 4px; }
        h2 { color: #334155; font-size: 14px; margin: 22px 0 8px; }
        .muted { color: #64748b; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #e2e8f0; width: 32%; }
        .user-list th { width: auto; }
    </style>
</head>
<body>
    <h1>Ficha de clase: {{ $class->name }}</h1>
    <p class="muted">Generada el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <tbody>
            <tr><th>ID</th><td>{{ $class->id }}</td></tr>
            <tr><th>Nombre</th><td>{{ $class->name }}</td></tr>
            <tr><th>Descripción</th><td>{{ $class->description ?: 'Sin descripción' }}</td></tr>
            <tr><th>Duración</th><td>{{ $class->duration_minutes }} minutos</td></tr>
            <tr><th>Capacidad</th><td>{{ $class->capacity ?? 'Sin límite definido' }}</td></tr>
            <tr><th>Intensidad</th><td>{{ $class->intensity ?: 'No especificada' }}</td></tr>
            <tr><th>Estado</th><td>{{ $class->is_active ? 'Activa' : 'Inactiva' }}</td></tr>
        </tbody>
    </table>

    <h2>Usuarios inscritos ({{ $class->users->count() }})</h2>
    <table class="user-list">
        <thead>
            <tr><th>Nombre</th><th>Correo electrónico</th><th>Documento</th></tr>
        </thead>
        <tbody>
            @forelse ($class->users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->document }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No hay usuarios inscritos.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
