<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StudentEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Use your student email address.');

            return;
        }

        if (! preg_match('/^(?:[0-9]{7}|[0-9]{2}[a-zA-Z]{2}[0-9]{4,5})@undergrad\.uis\.edu\.my$/i', $value)) {
            $fail('Use your student email address.');
        }
    }
}
