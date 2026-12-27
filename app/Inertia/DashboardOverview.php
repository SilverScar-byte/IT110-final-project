<?php

namespace App\Inertia;

use App\Models\Project;
use Inertia\ProvidesInertiaProperties;
use Inertia\RenderContext;

class DashboardOverview implements ProvidesInertiaProperties
{
    public function toInertiaProperties(RenderContext $context): iterable
    {
        if ($context->component !== 'Dashboard') {
            return [];
        }

        return [
            'stats' => fn () => Project::query()
                ->selectRaw('COUNT(*) AS total, COUNT(DISTINCT category) AS categories')
                ->selectRaw("COUNT(NULLIF(TRIM(project_url), '')) AS linked")
                ->toBase()->first(),
            'recentProjects' => fn () => Project::latest()->orderByDesc('id')
                ->limit(5)->get(['id', 'title', 'category', 'created_at']),
        ];
    }
}
