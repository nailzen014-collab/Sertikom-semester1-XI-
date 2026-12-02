<?php

namespace App\Rules;

use App\Services\CaptchaService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Captcha implements ValidationRule
{
    /**
     * @param  Closure(string): void  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $captcha = app(CaptchaService::class);

        if (! $captcha->enabled()) {
            return;
        }

        if (! is_string($value) || trim($value) === '') {
            $fail('CAPTCHA wajib diisi.');

            return;
        }

        if (! $captcha->verify($value)) {
            $fail('CAPTCHA tidak valid. Silakan muat ulang dan coba lagi.');
        }
    }
}
