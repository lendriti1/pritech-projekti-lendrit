<?php

namespace App\Http\Controllers;

use App\Models\Projekti;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectUserController extends Controller
{
    public function attach(Request $request, Projekti $projekti)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $projekti->anetaret()->syncWithoutDetaching([$request->user_id]);

        return response()->json([
            'anetaret' => $projekti->anetaret()->get(['users.id', 'users.name']),
        ]);
    }

    public function detach(Projekti $projekti, User $user)
    {
        $projekti->anetaret()->detach($user->id);

        return response()->json([
            'anetaret' => $projekti->anetaret()->get(['users.id', 'users.name']),
        ]);
    }
}