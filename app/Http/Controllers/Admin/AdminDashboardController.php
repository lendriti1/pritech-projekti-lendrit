<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aktiviteti;
use App\Models\Issue;
use App\Models\Projekti;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalUsers' => User::count(),
            'pendingUsers' => User::where('status', 'pending')->count(),
            'totalProjects' => Projekti::count(),
            'totalIssues' => Issue::count(),
        ];

        $aktivitetet = Aktiviteti::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'aktivitetet'));
    }
}