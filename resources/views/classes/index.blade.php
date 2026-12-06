@extends('layouts.app')

@section('title', 'Listado De Clases')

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
									<a href="{{ route('Classes.export.all.pdf') }}" target="_blank" rel="noopener" class="rounded-md bg-red-700 px-3 py-2 text-sm font-semibold text-white hover:bg-red-600">
										<i class="fas fa-file-pdf mr-1"></i> PDF general
									</a>
									<a href="{{ route('Classes.export.all.excel') }}" target="_blank" rel="noopener" class="rounded-md bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-600">
										<i class="fas fa-file-excel mr-1"></i> Excel general
									</a>
									<a href="{{ route('Classes.create') }}" class="rounded-md bg-yellow-400 px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-yellow-300" title="Nueva clase">
										<i class="fas fa-plus mr-1"></i> Nuevo
									</a>
								</div>
							</div>
						</div>
						<div class="card-body">	
							@if (session('success'))
								<div class="mb-4 rounded-lg border border-green-700 bg-green-900/40 px-4 py-3 text-green-200" role="status">
									{{ session('success') }}
								</div>
							@endif

							<div class="overflow-x-auto">
							<table id="example1" class="table table-bordered table-hover" style="width:100%">
    <thead class="text-primary">
        <tr>
            <th width="10px">ID</th>
            <th>Nombre de la Clase</th>
            <th>Duración</th> <!-- Cambiado de Horario -->
            <th>Cupos (Capacidad)</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th width="210px" class="whitespace-nowrap text-center">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($classes as $clase)
        <tr>
            <td>{{ $clase->id }}</td>
            <td>{{ $clase->name }}</td> <!-- Cambiado a ->name -->
            <td>{{ $clase->duration_minutes }} mins</td> <!-- Cambiado a ->duration_minutes -->
            <td>{{ $clase->capacity }}</td>
            <td>{{ $clase->description }}</td>
            <td>
                <form class="d-inline" action="{{ route('Classes.toggleStatus', $clase) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold text-white transition {{ $clase->is_active ? 'bg-green-600 hover:bg-green-500' : 'bg-slate-600 hover:bg-slate-500' }}"
                        aria-label="Cambiar estado de {{ $clase->name }}"
                    >
                        {{ $clase->is_active ? 'Activa' : 'Inactiva' }}
                    </button>
                </form>
            </td>
            <td class="whitespace-nowrap text-center">
                <div class="action-buttons inline-flex min-w-max items-center justify-center gap-2">
                    <a href="{{ route('Classes.show', $clase) }}" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-slate-700 text-gray-100 transition hover:bg-yellow-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-yellow-400" title="Ver clase" aria-label="Ver clase {{ $clase->name }}"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('Classes.export.single.pdf', $clase->id) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-red-700 text-white transition hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400" title="Exportar clase a PDF" aria-label="Exportar {{ $clase->name }} a PDF"><i class="fas fa-file-pdf"></i></a>
                    <a href="{{ route('Classes.export.single.excel', $clase->id) }}" target="_blank" rel="noopener" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-green-700 text-white transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400" title="Exportar clase a Excel" aria-label="Exportar {{ $clase->name }} a Excel"><i class="fas fa-file-excel"></i></a>
                    <a href="{{ route('Classes.edit', $clase->id) }}" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-blue-700 text-white transition hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400" title="Editar clase" aria-label="Editar clase {{ $clase->name }}"><i class="fas fa-pencil-alt"></i></a>
                    <form class="m-0 shrink-0 delete-form" action="{{ route('Classes.destroy', $clase->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta clase?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-red-900 text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400" title="Eliminar clase" aria-label="Eliminar clase {{ $clase->name }}"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No hay clases registradas actualmente.</td>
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