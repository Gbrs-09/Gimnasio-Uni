<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de clases</title>
    <style>
        @page { margin: 28px; }
        body { color: #1e293b; font-family: "DejaVu Sans", sans-serif; font-size: 9px; }
        h1 { color: #0f172a; font-size: 19px; margin-bottom: 4px; }
        .muted { color: #64748b; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #e2e8f0; }
        tfoot td { background: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Listado general de clases</h1>
    <p class="muted">Generado el {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Clase</th>
                <th>Duración</th>
                <th>Capacidad</th>
                <th>Intensidad</th>
                <th>Estado</th>
                <th>Usuarios inscritos</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $class->id }}</td>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->duration_minutes }} minutos</td>
                    <td>{{ $class->capacity ?? 'Sin límite' }}</td>
                    <td>{{ $class->intensity ?: 'No especificada' }}</td>
                    <td>{{ $class->is_active ? 'Activa' : 'Inactiva' }}</td>
                    <td>{{ $class->users->pluck('name')->implode(', ') ?: 'Ninguno' }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No hay clases registradas.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr><td colspan="7">Total de clases: {{ $classes->count() }}</td></tr>
        </tfoot>
    </table>
</body>
</html>
