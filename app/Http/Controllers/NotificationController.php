<?php

namespace App\Http\Controllers;

use App\Models\Njoftimi;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $njoftimet = $request->user()->njoftimet()->latest()->limit(10)->get();

        return response()->json($njoftimet);
    }

    public function markAsRead(Njoftimi $njoftimi)
    {
        if ($njoftimi->user_id !== auth()->id()) {
            abort(403);
        }

        $njoftimi->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}