@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-start justify-between">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">{{ $projekti->name }}</h2>
        <p class="mt-1 text-slate-600">{{ $projekti->description }}</p>
        <p class="mt-2 text-sm text-slate-400">
            Fillimi: {{ $projekti->start_date?->format('d/m/Y') ?? '-' }} | Afati: {{ $projekti->deadline?->format('d/m/Y') ?? '-' }}
        </p>
    </div>
    @if (auth()->user()->isAdmin())
        <div class="flex gap-2">
            <a href="{{ route('admin.projektet.edit', $projekti) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Edito</a>
            <form action="{{ route('admin.projektet.destroy', $projekti) }}" method="POST" onsubmit="return confirm('A jeni te sigurt?')">
                @csrf
                @method('DELETE')
                <button class="rounded-lg border border-red-300 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50">Fshi</button>
            </form>
        </div>
    @endif
</div>

@if (auth()->user()->isAdmin())
<div class="mb-8 rounded-xl bg-white p-5 shadow-sm border border-slate-100">
    <h4 class="mb-3 font-semibold text-slate-800">Anetaret e Projektit</h4>
    <div id="lista-anetare-projekti" class="mb-3 flex flex-wrap gap-2">
        @foreach ($projekti->anetaret as $user)
            <span class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-sm">
                {{ $user->name }}
                <button type="button" class="fshi-anetar-projekti text-slate-400 hover:text-red-600" data-user-id="{{ $user->id }}">×</button>
            </span>
        @endforeach
    </div>
    <form id="forma-shto-anetar-projekti" class="flex gap-2">
        <select id="zgjedh-anetar-projekti" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Zgjidh perdorues...</option>
            @foreach ($perdoruesit as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Shto</button>
    </form>
</div>
@endif

<div class="mb-4 flex items-center justify-between">
    <h4 class="text-lg font-semibold text-slate-800">Tasks</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.issues.create', ['project_id' => $projekti->id]) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Shto Task</a>
    @endif
</div>

<div class="overflow-x-auto rounded-xl border border-slate-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Titulli</th>
                <th class="px-4 py-3">Statusi</th>
                <th class="px-4 py-3">Prioriteti</th>
                <th class="px-4 py-3">Tags</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($projekti->issues as $issue)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">{{ $issue->title }}</td>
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
                        @foreach ($issue->tags as $tag)
                            <span class="rounded-full px-2 py-0.5 text-xs text-white" style="background-color: {{ $tag->color ?? '#999' }}">{{ $tag->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('issues.show', $issue) }}" class="text-indigo-600 hover:underline">Shiko</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@if (auth()->user()->isAdmin())
@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const projektiId = {{ $projekti->id }};

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    document.getElementById('forma-shto-anetar-projekti').addEventListener('submit', async (e) => {
        e.preventDefault();
        const userId = document.getElementById('zgjedh-anetar-projekti').value;
        if (!userId) return;

        const response = await fetch(`/admin/projektet/${projektiId}/anetaret`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ user_id: userId }),
        });

        const data = await response.json();
        rifresko(data.anetaret);
    });

    document.getElementById('lista-anetare-projekti').addEventListener('click', async (e) => {
        if (!e.target.classList.contains('fshi-anetar-projekti')) return;
        const userId = e.target.dataset.userId;

        const response = await fetch(`/admin/projektet/${projektiId}/anetaret/${userId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken },
        });

        const data = await response.json();
        rifresko(data.anetaret);
    });

    function rifresko(anetaret) {
        const lista = document.getElementById('lista-anetare-projekti');
        lista.innerHTML = anetaret.map(user => `
            <span class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-sm">
                ${escapeHtml(user.name)}
                <button type="button" class="fshi-anetar-projekti text-slate-400 hover:text-red-600" data-user-id="${user.id}">×</button>
            </span>
        `).join('');
    }
</script>
@endpush
@endif