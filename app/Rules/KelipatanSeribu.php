<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class KelipatanSeribu implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_numeric($value)) {
            $fail(':attribute harus berupa angka yang valid.');

            return;
        }

        $numericValue = (float) $value;

        if ($numericValue <= 0) {
            $fail(':attribute harus lebih besar dari 0.');

            return;
        }

        if (fmod($numericValue, 1000) !== 0.0) {
            $fail(':attribute harus berupa nominal kelipatan Rp 1.000 (contoh: 10.000, 25.000).');
        }
    }
}
