<?php

namespace App\Http\Controllers;

use App\Models\EventType;
use App\Models\Project;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request, SeoService $seo, SchemaService $schema): View
    {
        $eventTypes = EventType::query()->whereHas('projects', fn ($q) => $q->where('is_active', true))->orderBy('sort_order')->get();
        $activeType = $request->filled('tip') ? $eventTypes->firstWhere('slug', $request->query('tip')) : null;
        abort_if($request->filled('tip') && ! $activeType, 404);

        $projects = Project::query()->active()->with('eventType')
            ->when($activeType, fn ($q) => $q->where('event_type_id', $activeType->id))
            ->paginate(config('decorron.projects_per_page'))
            ->withQueryString();
        abort_if($projects->isEmpty() && $projects->currentPage() > 1, 404);

        $title = 'Портфолио – декорации от наши събития';
        $seo->title($projects->currentPage() > 1 ? $title.' – страница '.$projects->currentPage() : $title)
            ->description('Разгледайте декорации на Decorron от рождени дни, кръщенета, сватби и корпоративни събития във Велико Търново и цяла България.')
            ->canonical($activeType ? route('portfolio.index') : null)
            ->breadcrumbs([['name' => 'Портфолио', 'url' => route('portfolio.index')]]);

        $schema->projectList($projects->getCollection());

        return view('pages.portfolio', [
            'projects' => $projects,
            'eventTypes' => $eventTypes,
            'activeType' => $activeType,
        ]);
    }

    public function show(string $slug, SeoService $seo, SchemaService $schema): View|RedirectResponse
    {
        $project = Project::findBySlugOrRedirect($slug);
        if (is_string($project)) {
            return redirect()->to($project, 301);
        }
        abort_unless($project->is_active, 404);
        $project->load('eventType', 'products.category');

        $seo->title($project->meta_title ?: $project->title)
            ->description($project->meta_description ?: rtrim((string) ($project->excerpt ?: strip_tags((string) $project->description)), '.').'. '.($project->eventType?->name ?? 'Декорация').' с декорация от Decorron, Велико Търново.')
            ->image($project->og_image ?: $project->cover)
            ->type('article')
            ->breadcrumbs([
                ['name' => 'Портфолио', 'url' => route('portfolio.index')],
                ['name' => $project->title, 'url' => $project->url()],
            ]);

        $schema->project($project);

        $ordered = Project::query()->active()->get(['id', 'title', 'slug']);
        $index = $ordered->search(fn ($p) => $p->id === $project->id);

        return view('pages.project', [
            'project' => $project,
            'previous' => $index !== false && $index > 0 ? $ordered[$index - 1] : null,
            'next' => $index !== false && $index < $ordered->count() - 1 ? $ordered[$index + 1] : null,
            'relatedProducts' => $project->products->where('is_active', true)->values(),
        ]);
    }
}
