<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class StrongPasswordRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * Kebijakan kata sandi:
     * - Minimal 12 karakter
     * - Mengandung minimal 1 huruf kapital (A-Z)
     * - Mengandung minimal 1 huruf nonkapital (a-z)
     * - Mengandung minimal 1 angka (0-9)
     * - Mengandung minimal 1 karakter spesial (non-alfanumerik, bukan spasi)
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $value = (string) $value;

        return mb_strlen($value) >= 12
            && preg_match('/[A-Z]/', $value) === 1
            && preg_match('/[a-z]/', $value) === 1
            && preg_match('/[0-9]/', $value) === 1
            && preg_match('/[^A-Za-z0-9\s]/', $value) === 1;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Kata sandi harus minimal 12 karakter serta mengandung minimal 1 huruf kapital, 1 huruf nonkapital, 1 angka, dan 1 karakter spesial.';
    }
}
