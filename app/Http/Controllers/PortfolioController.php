<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $hero = config('portfolio.hero', []);
        $testimonials = config('portfolio.testimonials', []);

        $projects = PortfolioProject::published()
            ->orderByDesc('created_at')
            ->paginate(6)
            ->withQueryString();

        return view('portfolio', [
            'hero' => $hero,
            'projects' => $projects,
            'testimonials' => $testimonials,
        ]);
    }
}
