<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $projektet = $user->projektetCaktuara()->withCount('issues')->get();
        $issues = $user->issues()->with('projekti')->latest()->get();

        $statistikat = [
            'totalIssues' => $issues->count(),
            'completedIssues' => $issues->where('status', 'closed')->count(),
            'inProgressIssues' => $issues->where('status', 'in_progress')->count(),
            'openIssues' => $issues->where('status', 'open')->count(),
        ];

        return view('dashboard', compact('projektet', 'issues', 'statistikat'));
    }
}