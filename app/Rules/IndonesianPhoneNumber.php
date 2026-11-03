<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class IndonesianPhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_numeric($value)) {
            $fail('Masukkan nomor telepon Indonesia yang valid.');

            return;
        }

        // Clean common separator characters: spaces, hyphens, parentheses, dots
        $cleaned = preg_replace('/[\s\-\(\)\.]/', '', (string) $value);

        // Normalize +62 or 62 to 0
        if (str_starts_with($cleaned, '+62')) {
            $cleaned = '0'.substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '62')) {
            $cleaned = '0'.substr($cleaned, 2);
        }

        // Must start with 0 followed by digit 2-9, total 9-14 digits
        if (! preg_match('/^0[2-9][0-9]{7,12}$/', $cleaned)) {
            $fail('Masukkan nomor telepon Indonesia yang valid.');
        }
    }
}
