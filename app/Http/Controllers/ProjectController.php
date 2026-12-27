<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Projects/Index', [
            'projects' => Project::latest()->orderByDesc('id')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {
            Project::create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'project' => 'Could not create the project. Please try again.',
            ]);
        }

        return to_route('projects.index');
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        try {
            $project->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors(['project' => 'Could not save changes. Please try again.']);
        }

        return to_route('projects.index');
    }

    public function destroy(Project $project): RedirectResponse
    {
        try {
            $project->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors(['project' => 'Could not delete the project. Please try again.']);
        }

        return to_route('projects.index');
    }
}
