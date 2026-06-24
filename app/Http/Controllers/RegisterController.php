<?php

namespace App\Http\Controllers;

use App\Models\Njoftimi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'status' => 'pending',
        ]);

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Njoftimi::create([
                'user_id' => $admin->id,
                'message' => "Perdoruesi i ri {$user->name} kerkon miratim.",
                'url' => route('admin.users.index'),
            ]);
        }

        return redirect()->route('login')->with('success', 'Regjistrimi u krye me sukses. Prisni miratimin e administratorit.');
    }
}