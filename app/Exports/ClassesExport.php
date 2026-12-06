<?php

namespace App\Exports;

use App\Models\Classes;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClassesExport extends SafeExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Classes::query()
            ->with('users')
            ->orderBy('id')
            ->get()
            ->map(static fn (Classes $class): array => [
                $class->id,
                $class->name,
                $class->description ?? '',
                $class->duration_minutes,
                $class->capacity ?? '',
                $class->intensity ?? '',
                $class->is_active ? 'Activa' : 'Inactiva',
                $class->users->pluck('name')->implode(', '),
            ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Clase',
            'Descripción',
            'Duración (minutos)',
            'Capacidad',
            'Intensidad',
            'Estado',
            'Usuarios inscritos',
        ];
    }
}
