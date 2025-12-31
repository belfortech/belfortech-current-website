<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePortfolioProjectRequest;
use App\Http\Requests\Dashboard\UpdatePortfolioProjectRequest;
use App\Models\PortfolioProject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioProjectController extends Controller
{
    public function index(): View
    {
        $projects = PortfolioProject::orderByDesc('updated_at')->paginate(12);

        return view('dashboard.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.projects.create', [
            'project' => new PortfolioProject(),
        ]);
    }

    public function store(StorePortfolioProjectRequest $request): RedirectResponse
    {
        $data = $this->preparePayload($request);

        PortfolioProject::create($data);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('status', 'Project added to the portfolio.');
    }

    public function edit(PortfolioProject $project): View
    {
        return view('dashboard.projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdatePortfolioProjectRequest $request, PortfolioProject $project): RedirectResponse
    {
        $data = $this->preparePayload($request, $project);
        $project->update($data);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('status', 'Project updated.');
    }

    public function destroy(PortfolioProject $project): RedirectResponse
    {
        if ($project->image_path && str_starts_with($project->image_path, 'storage/')) {
            $relativePath = Str::after($project->image_path, 'storage/');
            Storage::disk('public')->delete($relativePath);
        }

        $project->delete();

        return redirect()
            ->route('dashboard.projects.index')
            ->with('status', 'Project removed.');
    }

    protected function preparePayload(Request $request, ?PortfolioProject $project = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($project && $project->image_path && str_starts_with($project->image_path, 'storage/')) {
                $relativePath = Str::after($project->image_path, 'storage/');
                Storage::disk('public')->delete($relativePath);
            }

            $path = $request->file('image')->store('portfolio', 'public');
            $data['image_path'] = 'storage/' . $path;
        } elseif (! empty($data['image_path'])) {
            $data['image_path'] = trim($data['image_path']);
        } elseif ($project) {
            unset($data['image_path']);
        }

        $data['title'] = trim($data['title']);

        if (! empty($data['title']) && (! $project || $project->title !== $data['title'])) {
            $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);
        }

        $data['category'] = ! empty($data['category']) ? trim($data['category']) : null;
        $data['headline'] = ! empty($data['headline']) ? trim($data['headline']) : null;
        $data['project_url'] = ! empty($data['project_url']) ? trim($data['project_url']) : null;
        $data['description'] = ! empty($data['description']) ? trim($data['description']) : null;
        $data['tags'] = $this->normaliseTags($data['tags'] ?? '');

        return $data;
    }

    protected function normaliseTags(?string $tags): ?array
    {
        $list = collect(explode(',', (string) $tags))
            ->map(static fn (string $tag) => trim($tag))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return ! empty($list) ? $list : null;
    }
}
