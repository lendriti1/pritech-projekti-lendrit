@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Tags</h2>

@if (auth()->user()->isAdmin())
<form method="POST" action="{{ route('admin.tags.store') }}" class="mb-6 flex flex-wrap items-end gap-3">
    @csrf
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Emri</label>
        <input type="text" name="name" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('name') }}">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Ngjyra</label>
        <input type="color" name="color" class="h-10 w-16 rounded-lg border border-slate-300" value="{{ old('color', '#6366f1') }}">
    </div>
    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Shto</button>
</form>
@endif

<div class="overflow-x-auto rounded-xl border border-slate-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Emri</th>
                <th class="px-4 py-3">Ngjyra</th>
                <th class="px-4 py-3">Tasks</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($tags as $tag)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3"><span class="rounded-full px-3 py-1 text-xs text-white" style="background-color: {{ $tag->color }}">{{ $tag->name }}</span></td>
                    <td class="px-4 py-3">{{ $tag->color }}</td>
                    <td class="px-4 py-3">{{ $tag->issues_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $tags->links() }}</div>
@endsection