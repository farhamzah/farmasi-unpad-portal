<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlyerTemplateRequest;
use App\Models\FlyerTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class FlyerTemplateController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', FlyerTemplate::class);

        $templates = FlyerTemplate::query()
            ->with('creator:id,name')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get()
            ->map(fn (FlyerTemplate $template) => [
                'id' => $template->id,
                'name' => $template->name,
                'code' => $template->code,
                'description' => $template->description,
                'is_active' => $template->is_active,
                'creator' => $template->creator?->name,
                'created_at' => $template->created_at?->toISOString(),
            ]);

        return Inertia::render('Admin/FlyerTemplates/Index', [
            'templates' => $templates,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', FlyerTemplate::class);

        return Inertia::render('Admin/FlyerTemplates/Create');
    }

    public function store(StoreFlyerTemplateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        FlyerTemplate::query()->create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? null,
            'layout_config' => isset($validated['layout_config'])
                ? json_decode($validated['layout_config'], true)
                : null,
            'is_active' => $request->boolean('is_active', true),
            'created_by_user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.flyer-templates.index')
            ->with('status', 'Flyer template created.');
    }
}
