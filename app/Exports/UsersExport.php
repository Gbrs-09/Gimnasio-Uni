<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport extends SafeExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return User::query()
            ->with('clases')
            ->orderBy('id')
            ->get()
            ->map(static fn (User $user): array => [
                $user->id,
                $user->name,
                $user->email,
                $user->document,
                $user->phone ?? '',
                $user->role,
                $user->is_active ? 'Activo' : 'Inactivo',
                $user->clases->pluck('name')->implode(', '),
                $user->created_at?->format('Y-m-d H:i:s') ?? '',
            ]);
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
