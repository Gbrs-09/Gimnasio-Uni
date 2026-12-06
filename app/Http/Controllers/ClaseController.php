<?php

namespace App\Http\Controllers;

use App\Exports\ClassesExport;
use App\Exports\ClassExport;
use App\Models\Classes;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClaseController extends Controller
{
    public function index()
    {
        $classes = Classes::all();

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $clase = new Classes;
        $clase->name = $validated['name'];
        $clase->description = $validated['description'] ?? null;
        $clase->duration_minutes = $validated['duration_minutes'];
        $clase->capacity = $validated['capacity'];
        $clase->is_active = true;
        $clase->save();

        return redirect()->route('Classes.index')->with('success', 'La clase se creó exitosamente.');
    }

    public function show(Classes $class): View
    {
        return view('classes.show', ['clase' => $class]);
    }

    public function exportClassPdf(int $id): Response
    {
        $class = Classes::with('users')->findOrFail($id);
        $data = ['class' => $class];

        return Pdf::loadView('exports.classes.single', $data)
            ->setPaper('a4', 'portrait')
            ->stream("clase-{$class->id}.pdf");
    }

    public function exportClassesPdf(): Response
    {
        $classes = Classes::with('users')->orderBy('id')->get();
        $data = ['classes' => $classes];

        return Pdf::loadView('exports.classes.general', $data)
            ->setPaper('a4', 'portrait')
            ->stream('clases-general.pdf');
    }

    public function exportClassExcel(int $id): BinaryFileResponse
    {
        $class = Classes::with('users')->findOrFail($id);

        return Excel::download(new ClassExport($class), "clase-{$class->id}.xlsx");
    }

    public function exportClassesExcel(): BinaryFileResponse
    {
        return Excel::download(new ClassesExport, 'clases-general.xlsx');
    }

    public function edit(Classes $class): View
    {
        return view('classes.edit', ['clase' => $class]);
    }

    public function update(Request $request, Classes $class): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $class->update($validated);

        return redirect()->route('Classes.index')->with('success', 'La clase se actualizó exitosamente.');
    }

    public function destroy(Classes $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('Classes.index')->with('success', 'Clase eliminada exitosamente.');
    }

    public function toggleStatus(Classes $class): RedirectResponse
    {
        $class->is_active = ! $class->is_active;
        $class->save();

        $message = $class->is_active
            ? 'La clase fue activada exitosamente.'
            : 'La clase fue desactivada exitosamente.';

        return redirect()->route('Classes.index')->with('success', $message);
    }
}
