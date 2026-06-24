<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Aktiviteti;
use App\Models\Issue;
use App\Models\Projekti;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $issues = Issue::with(['projekti', 'tags'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($request->tag, fn ($query, $tagId) => $query->whereHas('tags', fn ($q) => $q->where('tags.id', $tagId)))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tags = Tag::orderBy('name')->get();

        return view('issues.index', compact('issues', 'tags'));
    }

    public function search(Request $request)
    {
        $term = $request->query('q', '');

        $issues = Issue::with('projekti')
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            })
            ->latest()
            ->limit(15)
            ->get();

        return response()->json(
            $issues->map(fn ($issue) => [
                'id' => $issue->id,
                'title' => $issue->title,
                'status' => $issue->status,
                'priority' => $issue->priority,
                'projekti' => $issue->projekti->name,
                'url' => route('issues.show', $issue),
            ])
        );
    }

    public function create(Request $request)
    {
        $projektet = Projekti::orderBy('name')->get();
        $selectedProjectId = $request->query('project_id');

        return view('issues.create', compact('projektet', 'selectedProjectId'));
    }

    public function store(StoreIssueRequest $request)
    {
        $issue = Issue::create($request->validated());

        Aktiviteti::regjistro('issue_created', "Krijoi task-un '{$issue->title}'");

        return redirect()->route('issues.show', $issue)
            ->with('success', 'Task u krijua me sukses.');
    }

    public function show(Issue $issue)
    {
        $issue->load(['projekti', 'tags', 'anetaret']);
        $tags = Tag::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('issues.show', compact('issue', 'tags', 'users'));
    }

    public function edit(Issue $issue)
    {
        $projektet = Projekti::orderBy('name')->get();

        return view('issues.edit', compact('issue', 'projektet'));
    }

    public function update(UpdateIssueRequest $request, Issue $issue)
    {
        $issue->update($request->validated());

        Aktiviteti::regjistro('issue_updated', "Perditesoi task-un '{$issue->title}'");

        return redirect()->route('issues.show', $issue)
            ->with('success', 'Task u perditesua.');
    }

    public function updateStatus(Request $request, Issue $issue)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $user = $request->user();

        if (! $user->isAdmin() && ! $issue->anetaret->contains($user->id)) {
            abort(403);
        }

        $issue->update(['status' => $request->status]);

        Aktiviteti::regjistro('issue_status_updated', "{$user->name} ndryshoi statusin e '{$issue->title}' ne {$request->status}");

        return back()->with('success', 'Statusi u perditesua.');
    }

    public function destroy(Issue $issue)
    {
        Aktiviteti::regjistro('issue_deleted', "Fshiu task-un '{$issue->title}'");

        $issue->delete();

        return redirect()->route('issues.index')
            ->with('success', 'Task u fshi.');
    }
}