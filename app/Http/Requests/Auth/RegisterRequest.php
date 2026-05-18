<?php

namespace App\Http\Requests\Auth;

use App\Rules\StudentEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'matric' => ['required', 'string', 'max:50', 'unique:users,matric'],
            'email' => ['required', 'email', new StudentEmail, 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('email')) {
            $merge['email'] = strtolower(trim((string) $this->input('email')));
        }

        if ($this->has('matric')) {
            $merge['matric'] = trim((string) $this->input('matric'));
        }

        if ($this->has('name')) {
            $merge['name'] = trim((string) $this->input('name'));
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }
}
