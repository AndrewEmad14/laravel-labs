<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class NoSpecialCharachters implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $no_special ="/^[a-zA-Z0-9\s]+$/";
        
        if (!preg_match($no_special,$value)) {
            $fail('The :attribute  must not contain special characters');
        }
    }
}

