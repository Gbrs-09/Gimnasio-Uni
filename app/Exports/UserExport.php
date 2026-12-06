<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserExport extends SafeExport implements FromArray, WithHeadings
{
    public function __construct(private readonly User $user) {}

    public function array(): array
    {
        return [[
            $this->user->id,
            $this->user->name,
            $this->user->email,
            $this->user->document,
            $this->user->phone ?? '',
            $this->user->role,
            $this->user->is_active ? 'Activo' : 'Inactivo',
            $this->user->clases->pluck('name')->implode(', '),
            $this->user->created_at?->format('Y-m-d H:i:s') ?? '',
        ]];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Correo electrónico',
            'Documento',
            'Teléfono',
            'Rol',
            'Estado',
            'Clases inscritas',
            'Fecha de registro',
        ];
    }
}
