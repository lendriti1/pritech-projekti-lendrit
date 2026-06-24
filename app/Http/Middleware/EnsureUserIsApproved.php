<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status === 'pending') {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Llogaria juaj eshte ne pritje te miratimit nga admin.',
            ]);
        }

        if ($user && $user->status === 'rejected') {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Llogaria juaj eshte refuzuar. Kontaktoni administratorin.',
            ]);
        }

        return $next($request);
    }
}