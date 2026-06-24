<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aktiviteti;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->search, fn ($query, $search) => $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update(['status' => 'approved']);

        Aktiviteti::regjistro('user_approved', "Miratoi perdoruesin {$user->name}");

        return back()->with('success', 'Perdoruesi u miratua.');
    }

    public function reject(User $user)
    {
        $user->update(['status' => 'rejected']);

        Aktiviteti::regjistro('user_rejected', "Refuzoi perdoruesin {$user->name}");

        return back()->with('success', 'Perdoruesi u refuzua.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        Aktiviteti::regjistro('user_role_updated', "Ndryshoi rolin e {$user->name} ne {$request->role}");

        return back()->with('success', 'Roli u perditesua.');
    }

    public function destroy(User $user)
    {
        Aktiviteti::regjistro('user_deleted', "Fshiu perdoruesin {$user->name}");

        $user->delete();

        return back()->with('success', 'Perdoruesi u fshi.');
    }
}