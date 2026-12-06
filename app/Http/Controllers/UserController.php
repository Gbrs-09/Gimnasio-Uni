<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Exports\UsersExport;
use App\Models\Classes;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $clases = Classes::orderBy('name')->get();

        return view('users.create', compact('clases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'document' => ['required', 'string', 'max:255', 'unique:users,document'],
            'password' => ['required', 'string', 'min:8'],
            'clases' => ['nullable', 'array'],
            'clases.*' => ['integer', 'exists:classes,id'],
        ]);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->document = $validated['document'];
        $user->password = Hash::make($validated['password']);
        $user->role = 'member';
        $user->save();

        $this->syncClases($user, $validated['clases'] ?? []);

        return redirect()->route('Users.index')->with('success', 'El usuario se registró exitosamente.');
    }

    public function show(User $user)
    {
        // Carga la relación de clases del usuario antes de pasar a la vista
        $user->load('clases');

        return view('users.show', compact('user'));
    }

    public function exportUserPdf(int $id): Response
    {
        $user = User::with('clases')->findOrFail($id);
        $data = ['user' => $user];

        return Pdf::loadView('exports.users.single', $data)
            ->setPaper('a4', 'portrait')
            ->stream("usuario-{$user->id}.pdf");
    }

    public function exportUsersPdf(): Response
    {
        $users = User::with('clases')->orderBy('id')->get();
        $data = ['users' => $users];

        return Pdf::loadView('exports.users.general', $data)
            ->setPaper('a4', 'portrait')
            ->stream('usuarios-general.pdf');
    }

    public function exportUserExcel(int $id): BinaryFileResponse
    {
        $user = User::with('clases')->findOrFail($id);

        return Excel::download(new UserExport($user), "usuario-{$user->id}.xlsx");
    }

    public function exportUsersExcel(): BinaryFileResponse
    {
        return Excel::download(new UsersExport, 'usuarios-general.xlsx');
    }

    // 1. Mostrar el formulario de edición con las clases
    public function edit(User $user): View
    {
        $clases = Classes::orderBy('name')->get();

        return view('users.edit', compact('user', 'clases'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'clases' => ['nullable', 'array'],
            'clases.*' => ['integer', 'exists:classes,id'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        $this->syncClases($user, $validated['clases'] ?? []);

        return redirect()->route('Users.index')->with('success', 'Usuario y clases actualizados exitosamente.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('Users.index')->with('success', 'Usuario eliminado exitosamente.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $user->is_active = ! $user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'El usuario fue activado exitosamente.'
            : 'El usuario fue desactivado exitosamente.';

        return redirect()->route('Users.index')->with('success', $message);
    }

    /**
     * @param  array<int, int|string>  $classIds
     */
    private function syncClases(User $user, array $classIds): void
    {
        $existingClassIds = $user->clases()->pluck('classes.id')->all();
        $classes = [];

        foreach ($classIds as $classId) {
            $classId = (int) $classId;
            $classes[$classId] = in_array($classId, $existingClassIds, true)
                ? []
                : ['day_input' => now()];
        }

        $user->clases()->sync($classes);
    }
}
