<?php

namespace Database\Seeders;

use App\Models\PortfolioProject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PortfolioProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = config('portfolio.projects', []);

        foreach ($projects as $project) {
            $title = Arr::get($project, 'title');
            if (! $title) {
                continue;
            }

            $payload = [
                'category' => Arr::get($project, 'category'),
                'headline' => Arr::get($project, 'headline') ?? Arr::get($project, 'description'),
                'description' => Arr::get($project, 'description'),
                'image_path' => Arr::get($project, 'image'),
                'project_url' => Arr::get($project, 'url'),
                'tags' => Arr::get($project, 'tags', []),
                'status' => Arr::get($project, 'status', 'published'),
            ];

            PortfolioProject::updateOrCreate(
                ['slug' => Str::slug($title)],
                array_merge(['title' => $title], $payload)
            );
        }
    }
}
