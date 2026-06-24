<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjektiRequest;
use App\Http\Requests\UpdateProjektiRequest;
use App\Models\Aktiviteti;
use App\Models\Projekti;
use App\Models\User;

class ProjektiController extends Controller
{
    public function index()
    {
        $projektet = Projekti::withCount('issues')->latest()->paginate(9);

        return view('projekte.index', compact('projektet'));
    }

    public function create()
    {
        return view('projekte.create');
    }

    public function store(StoreProjektiRequest $request)
    {
        $projekti = Projekti::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        Aktiviteti::regjistro('project_created', "Krijoi projektin '{$projekti->name}'");

        return redirect()->route('projektet.show', $projekti)
            ->with('success', 'Projekti u krijua me sukses.');
    }

    public function show(Projekti $projekti)
    {
        $projekti->load(['issues.tags', 'pronari', 'anetaret']);
        $perdoruesit = User::orderBy('name')->get();

        return view('projekte.show', compact('projekti', 'perdoruesit'));
    }

    public function edit(Projekti $projekti)
    {
        return view('projekte.edit', compact('projekti'));
    }

    public function update(UpdateProjektiRequest $request, Projekti $projekti)
    {
        $projekti->update($request->validated());

        Aktiviteti::regjistro('project_updated', "Perditesoi projektin '{$projekti->name}'");

        return redirect()->route('projektet.show', $projekti)
            ->with('success', 'Projekti u perditesua.');
    }

    public function destroy(Projekti $projekti)
    {
        Aktiviteti::regjistro('project_deleted', "Fshiu projektin '{$projekti->name}'");

        $projekti->delete();

        return redirect()->route('projektet.index')
            ->with('success', 'Projekti u fshi.');
    }
}