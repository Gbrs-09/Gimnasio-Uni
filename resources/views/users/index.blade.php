@extends('layouts.app')

@section('title', 'Listado De Usuarios')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <div class="card-header bg-secondary" style="font-size: 1.75rem; font-weight: 500; line-height: 1.2; margin-bottom: 0.5rem;">

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span>@yield('title')</span>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('Users.export.all.pdf') }}" target="_blank" rel="noopener" class="rounded-md bg-red-700 px-3 py-2 text-sm font-semibold text-white hover:bg-red-600">
                                        <i class="fas fa-file-pdf mr-1"></i> PDF general
                                    </a>
                                    <a href="{{ route('Users.export.all.excel') }}" target="_blank" rel="noopener" class="rounded-md bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-600">
                                        <i class="fas fa-file-excel mr-1"></i> Excel general
                                    </a>
                                    <a href="{{ route('Users.create') }}" class="rounded-md bg-yellow-400 px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-yellow-300" title="Nuevo usuario">
                                        <i class="fas fa-plus mr-1"></i> Nuevo
                                    </a>
                                </div>
                            </div>

                        </div>

                        <div class="card-body">

                            <div class="overflow-x-auto">
                            <table id="example1" class="table table-bordered table-hover" style="width:100%">

                                <thead class="text-primary">
                                    <tr>
                                        <th width="10px">ID</th>
                                        <th>Nombre Completo</th>
                                        <th>Correo Electrónico</th>
                                        <th>Fecha de Registro</th>
                                        <th>Estado</th>
                                        <th width="210px" class="whitespace-nowrap text-center">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($users as $user)

                                    <tr>

                                        <td>{{ $user->id }}</td>

                                        <td>{{ $user->name }}</td>

                                        <td>{{ $user->email }}</td>

                                        <td>
                                            {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'Sin fecha' }}
                                        </td>

                                        <td>
                                            <form class="d-inline" action="{{ route('Users.toggleStatus', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold text-white transition {{ $user->is_active ? 'bg-green-600 hover:bg-green-500' : 'bg-slate-600 hover:bg-slate-500' }}"
                                                    aria-label="Cambiar estado de {{ $user->name }}"
                                                >
                                                    {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                                </button>
                                            </form>
                                        </td>

                                         <td class="whitespace-nowrap text-center">
                                             <div class="action-buttons inline-flex min-w-max items-center justify-center gap-2">
                                                 <a href="{{ route('Users.show', $user->id) }}" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-slate-700 text-gray-100 transition hover:bg-yellow-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-yellow-400" title="Ver usuario" aria-label="Ver usuario {{ $user->name }}">
                                                     <i class="fas fa-eye"></i>
                                                 </a>
                                                 <a href="{{ route('Users.export.single.pdf', $user->id) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-red-700 text-white transition hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400" title="Exportar usuario a PDF" aria-label="Exportar {{ $user->name }} a PDF">
                                                     <i class="fas fa-file-pdf"></i>
                                                 </a>
                                                 <a href="{{ route('Users.export.single.excel', $user->id) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-green-700 text-white transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400" title="Exportar usuario a Excel" aria-label="Exportar {{ $user->name }} a Excel">
                                                     <i class="fas fa-file-excel"></i>
                                                 </a>
                                                 <a href="{{ route('Users.edit', $user->id) }}" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-blue-700 text-white transition hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400" title="Editar usuario" aria-label="Editar usuario {{ $user->name }}">
                                                     <i class="fas fa-pencil-alt"></i>
                                                 </a>
                                                 <form class="m-0 shrink-0 delete-form" action="{{ route('Users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                                     @csrf
                                                     @method('DELETE')
                                                     <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-red-900 text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400" title="Eliminar usuario" aria-label="Eliminar usuario {{ $user->name }}">
                                                         <i class="fas fa-trash-alt"></i>
                                                     </button>
                                                 </form>
                                             </div>
                                         </td>

                                    </tr>

                                    @empty

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No hay usuarios registrados actualmente.
                                        </td>
                                    </tr>

                                    @endforelse

                                </tbody>

                            </table>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection