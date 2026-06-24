<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomentiRequest;
use App\Models\Issue;

class KomentiController extends Controller
{
    public function index(Issue $issue)
    {
        $komentet = $issue->komentet()->latest()->paginate(5);

        return response()->json($komentet);
    }

    public function store(StoreKomentiRequest $request, Issue $issue)
    {
        $komenti = $issue->komentet()->create($request->validated());

        return response()->json($komenti, 201);
    }
}