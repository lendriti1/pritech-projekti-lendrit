@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Admin Dashboard</h2>

<div class="grid gap-4 md:grid-cols-4 mb-8">
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Perdorues Gjithsej</p>
        <p class="mt-1 text-2xl font-bold">{{ $stats['totalUsers'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Ne Pritje</p>
        <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pendingUsers'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Projektet</p>
        <p class="mt-1 text-2xl font-bold">{{ $stats['totalProjects'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Detyrat</p>
        <p class="mt-1 text-2xl font-bold">{{ $stats['totalIssues'] }}</p>
    </div>
</div>

<h3 class="mb-3 text-lg font-semibold text-slate-800">Aktiviteti i fundit</h3>
<div class="rounded-xl border border-slate-100 bg-white shadow-sm divide-y divide-slate-100">
    @forelse ($aktivitetet as $aktiviteti)
        <div class="px-4 py-3 text-sm">
            <span class="font-medium text-slate-800">{{ $aktiviteti->user->name ?? 'Sistemi' }}</span>
            <span class="text-slate-600">{{ $aktiviteti->description }}</span>
            <span class="ml-2 text-xs text-slate-400">{{ $aktiviteti->created_at->diffForHumans() }}</span>
        </div>
    @empty
        <div class="px-4 py-3 text-sm text-slate-500">Nuk ka aktivitet te regjistruar.</div>
    @endforelse
</div>
@endsection