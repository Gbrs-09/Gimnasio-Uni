<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuario {{ $user->id }}</title>
    <style>
        @page { margin: 32px; }
        body { color: #1e293b; font-family: "DejaVu Sans", sans-serif; font-size: 11px; }
        h1 { color: #0f172a; font-size: 21px; margin-bottom: 4px; }
        h2 { color: #334155; font-size: 14px; margin: 22px 0 8px; }
        .muted { color: #64748b; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #e2e8f0; width: 32%; }
        .class-list th { width: auto; }
    </style>
</head>
<body>
    <h1>Ficha de usuario</h1>
    <p class="muted">Generada el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <tbody>
            <tr><th>ID</th><td>{{ $user->id }}</td></tr>
            <tr><th>Nombre</th><td>{{ $user->name }}</td></tr>
            <tr><th>Correo electrónico</th><td>{{ $user->email }}</td></tr>
            <tr><th>Documento</th><td>{{ $user->document }}</td></tr>
            <tr><th>Teléfono</th><td>{{ $user->phone ?: 'No registrado' }}</td></tr>
            <tr><th>Rol</th><td>{{ ucfirst($user->role ?? 'member') }}</td></tr>
            <tr><th>Estado</th><td>{{ $user->is_active ? 'Activo' : 'Inactivo' }}</td></tr>
            <tr><th>Fecha de registro</th><td>{{ $user->created_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}</td></tr>
        </tbody>
    </table>

    <h2>Clases inscritas ({{ $user->clases->count() }})</h2>
    <table class="class-list">
        <thead>
            <tr><th>Clase</th><th>Duración</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @forelse ($user->clases as $class)
                <tr>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->duration_minutes }} minutos</td>
                    <td>{{ $class->is_active ? 'Activa' : 'Inactiva' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No tiene clases inscritas.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
