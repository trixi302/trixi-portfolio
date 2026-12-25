<?php

namespace App\Http\Controllers;

use App\Http\Requests\PortfolioItemRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioItemController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('ManageProjects', [
            'projects' => Project::query()->latest('id')->get(),
        ]);
    }

    public function store(PortfolioItemRequest $request): RedirectResponse
    {
        Project::create($request->validated());

        return to_route('projects.manage')->with('notice', 'Project saved to your portfolio.');
    }

    public function update(PortfolioItemRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return to_route('projects.manage')->with('notice', 'Project changes saved.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        if (! $request->user()?->is_owner) {
            abort(403, 'Only the portfolio owner can remove projects.');
        }

        $project->delete();

        return to_route('projects.manage')->with('notice', 'Project removed from your portfolio.');
    }
}
