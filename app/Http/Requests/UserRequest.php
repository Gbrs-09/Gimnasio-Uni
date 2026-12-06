<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Validaciones cuando se crea un usuario (POST)
        if ($this->isMethod('post')) {
            return [
                'name' => 'required|string|max:255', // Nombre completo del usuario
                'document' => 'required|string|max:50|unique:users,document', // Documento único
                'phone' => 'nullable|string|max:20', // Teléfono opcional
                'email' => 'required|string|email|max:255|unique:users,email', // Correo único
                'password' => 'required|string|min:6', // Contraseña obligatoria
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Foto de perfil opcional (coincidiendo con la columna 'photo')
            ];
        }

        // Validaciones cuando se actualiza un usuario (PUT / PATCH)
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Nota: Se usa '$this->route('user')' para ignorar el email/documento del usuario actual al editar
            $userId = $this->route('user') ? $this->route('user')->id : null;

            return [
                'name' => 'required|string|max:255',
                'document' => 'required|string|max:50|unique:users,document,' . $userId,
                'phone' => 'nullable|string|max:20',
                'email' => 'required|string|email|max:255|unique:users,email,' . $userId,
                'password' => 'nullable|string|min:6', // Al editar, la contraseña puede ser opcional si no se cambia
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ];
        }

        return [];
    }
}