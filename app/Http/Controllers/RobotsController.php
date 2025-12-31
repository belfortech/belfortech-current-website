<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /dashboard',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode(PHP_EOL, $lines), 200, ['Content-Type' => 'text/plain']);
    }
}
