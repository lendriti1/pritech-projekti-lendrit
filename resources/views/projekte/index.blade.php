@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h2 class="text-2xl font-bold text-slate-800">Projektet</h2>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.projektet.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Krijo Projekt</a>
    @endif
</div>

<div class="grid gap-4 md:grid-cols-3">
    @foreach ($projektet as $projekti)
        <a href="{{ route('projektet.show', $projekti) }}" class="rounded-xl bg-white p-5 shadow-sm border border-slate-100 hover:shadow-md transition">
            <h3 class="font-semibold text-slate-800">{{ $projekti->name }}</h3>
            <p class="mt-1 text-sm text-slate-500 line-clamp-2">{{ $projekti->description }}</p>
            <p class="mt-3 text-xs text-slate-400">{{ $projekti->issues_count }} detyra</p>
        </a>
    @endforeach
</div>

<div class="mt-6">{{ $projektet->links() }}</div>
@endsection