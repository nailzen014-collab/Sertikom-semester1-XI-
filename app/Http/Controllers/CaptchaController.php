<?php

namespace App\Http\Controllers;

use App\Services\CaptchaService;
use Illuminate\Http\Response;

class CaptchaController extends Controller
{
    public function __invoke(CaptchaService $captcha): Response
    {
        $code = $captcha->generate((int) config('captcha.length', 5));

        return response($captcha->image($code), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}
