<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreviewApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'Faculty' => ['required', 'string', Rule::in(config('matric.faculties'))],
            'Programme' => ['required', 'string', Rule::in(array_keys(config('matric.programmes')))],
            'PhoneNo' => ['required', 'string', 'max:50'],
            'Session' => ['required', 'string', Rule::in(config('matric.sessions'))],
            'Photo' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }
}
