<?php

namespace App\Services;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

class CaptchaService
{
    private const SESSION_KEY = 'captcha_code';

    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function __construct(private Session $session) {}

    public function enabled(): bool
    {
        return (bool) config('captcha.enabled', true);
    }

    public function generate(int $length = 5): string
    {
        $code = '';
        $max = strlen(self::ALPHABET) - 1;

        for ($i = 0; $i < $length; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        $this->session->put(self::SESSION_KEY, $code);

        return $code;
    }

    public function verify(?string $input): bool
    {
        $expected = $this->session->get(self::SESSION_KEY);

        $this->session->forget(self::SESSION_KEY);

        if (! is_string($expected) || ! is_string($input)) {
            return false;
        }

        return hash_equals($expected, Str::upper(trim($input)));
    }

    public function image(string $code): string
    {
        $characters = '';
        $width = 26;
        $left = 16;

        foreach (str_split($code) as $index => $character) {
            $x = $left + ($index * $width);
            $y = random_int(30, 37);
            $rotation = random_int(-18, 18);
            $characters .= sprintf(
                '<text x="%d" y="%d" transform="rotate(%d %d %d)" font-family="monospace" font-size="26" font-weight="700" fill="#1c4335" text-anchor="middle">%s</text>',
                $x,
                $y,
                $rotation,
                $x,
                $y,
                htmlspecialchars($character, ENT_QUOTES),
            );
        }

        $noise = '';
        for ($i = 0; $i < 4; $i++) {
            $noise .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#c9a227" stroke-width="1" opacity="0.45"/>',
                random_int(0, 160),
                random_int(0, 48),
                random_int(0, 160),
                random_int(0, 48),
            );
        }

        for ($i = 0; $i < 18; $i++) {
            $noise .= sprintf(
                '<circle cx="%d" cy="%d" r="1" fill="#1c4335" opacity="0.35"/>',
                random_int(0, 160),
                random_int(0, 48),
            );
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="48" viewBox="0 0 160 48" role="img" aria-label="CAPTCHA">'
            .'<rect width="160" height="48" rx="8" fill="#f5f1e6"/>'
            .$noise
            .$characters
            .'</svg>';
    }
}
