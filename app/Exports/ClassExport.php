<?php

namespace App\Exports;

use App\Models\Classes;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClassExport extends SafeExport implements FromArray, WithHeadings
{
    public function __construct(private readonly Classes $class) {}

    public function array(): array
    {
        return [[
            $this->class->id,
            $this->class->name,
            $this->class->description ?? '',
            $this->class->duration_minutes,
            $this->class->capacity ?? '',
            $this->class->intensity ?? '',
            $this->class->is_active ? 'Activa' : 'Inactiva',
            $this->class->users->pluck('name')->implode(', '),
        ]];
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
