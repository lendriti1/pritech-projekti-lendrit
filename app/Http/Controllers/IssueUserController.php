<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Njoftimi;
use App\Models\User;
use Illuminate\Http\Request;

class IssueUserController extends Controller
{
    public function attach(Request $request, Issue $issue)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $issue->anetaret()->syncWithoutDetaching([$request->user_id]);

        Njoftimi::create([
            'user_id' => $request->user_id,
            'message' => "Ju u caktuat ne task-un '{$issue->title}'.",
            'url' => route('issues.show', $issue),
        ]);

        return response()->json([
            'anetaret' => $issue->anetaret()->get(['users.id', 'users.name']),
        ]);
    }

    public function detach(Issue $issue, User $user)
    {
        $issue->anetaret()->detach($user->id);

        return response()->json([
            'anetaret' => $issue->anetaret()->get(['users.id', 'users.name']),
        ]);
    }
}