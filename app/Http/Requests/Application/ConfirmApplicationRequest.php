<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConfirmApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();

        return $user !== null && $this->input('Matric') === $user->matric;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'NAME' => ['required', 'string', 'max:255'],
            'Matric' => ['required', 'string', 'max:50'],
            'Faculty' => ['required', 'string', Rule::in(config('matric.faculties'))],
            'Programme' => ['required', 'string', Rule::in(array_keys(config('matric.programmes')))],
            'PhoneNo' => ['required', 'string', 'max:50'],
            'Session' => ['required', 'string', Rule::in(config('matric.sessions'))],
            'Photo' => ['required', 'string', 'max:255'],
        ];
    }
}
