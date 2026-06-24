@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Dashboard</h2>

<div class="grid gap-4 md:grid-cols-4 mb-8">
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Detyra Gjithsej</p>
        <p class="mt-1 text-2xl font-bold">{{ $statistikat['totalIssues'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Hapur</p>
        <p class="mt-1 text-2xl font-bold text-amber-600">{{ $statistikat['openIssues'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Ne progres</p>
        <p class="mt-1 text-2xl font-bold text-blue-600">{{ $statistikat['inProgressIssues'] }}</p>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">Perfunduar</p>
        <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $statistikat['completedIssues'] }}</p>
    </div>
</div>

<h3 class="mb-3 text-lg font-semibold text-slate-800">Projektet e mia</h3>
<div class="grid gap-4 md:grid-cols-3 mb-8">
    @forelse ($projektet as $projekti)
        <a href="{{ route('projektet.show', $projekti) }}" class="rounded-xl bg-white p-5 shadow-sm border border-slate-100 hover:shadow-md transition">
            <p class="font-semibold text-slate-800">{{ $projekti->name }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ $projekti->issues_count }} detyra</p>
        </a>
    @empty
        <p class="text-sm text-slate-500">Nuk jeni caktuar ne asnje projekt.</p>
    @endforelse
</div>

<h3 class="mb-3 text-lg font-semibold text-slate-800">Detyrat e mia</h3>
<div class="overflow-x-auto rounded-xl border border-slate-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Titulli</th>
                <th class="px-4 py-3">Projekti</th>
                <th class="px-4 py-3">Statusi</th>
                <th class="px-4 py-3">Prioriteti</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($issues as $issue)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">{{ $issue->title }}</td>
                    <td class="px-4 py-3">{{ $issue->projekti->name }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium
                            @class([
                                'bg-amber-100 text-amber-700' => $issue->status === 'open',
                                'bg-blue-100 text-blue-700' => $issue->status === 'in_progress',
                                'bg-emerald-100 text-emerald-700' => $issue->status === 'closed',
                            ])">
                            {{ $issue->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $issue->priority }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('issues.show', $issue) }}" class="text-indigo-600 hover:underline">Shiko</a>
                    </td>
                </tr>
            @empty
                <tr><td class="px-4 py-3 text-slate-500" colspan="5">Nuk keni detyra te caktuara.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection