<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function show(string $slug): View
    {
        $services = collect(config('services.items', []));

        $service = $services->firstWhere('slug', $slug);

        abort_if(empty($service), 404);

        $related = $services
            ->reject(fn ($item) => $item['slug'] === $slug)
            ->take(3)
            ->values();

        return view('services.show', [
            'service' => $service,
            'relatedServices' => $related,
        ]);
    }
}
