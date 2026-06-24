@extends('layouts.app')

@section('content')
<div class="mb-6 flex items-start justify-between">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">{{ $issue->title }}</h2>
        <p class="mt-1 text-slate-600">{{ $issue->description }}</p>
        <p class="mt-2 text-sm text-slate-400">
            Projekti: <a href="{{ route('projektet.show', $issue->projekti) }}" class="text-indigo-600 hover:underline">{{ $issue->projekti->name }}</a>
            | Prioriteti: {{ $issue->priority }}
            | Afati: {{ $issue->due_date?->format('d/m/Y') ?? '-' }}
        </p>
    </div>
    @if (auth()->user()->isAdmin())
        <div class="flex gap-2">
            <a href="{{ route('admin.issues.edit', $issue) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Edito</a>
            <form action="{{ route('admin.issues.destroy', $issue) }}" method="POST" onsubmit="return confirm('A jeni te sigurt?')">
                @csrf
                @method('DELETE')
                <button class="rounded-lg border border-red-300 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50">Fshi</button>
            </form>
        </div>
    @endif
</div>

<div class="mb-6 rounded-xl bg-white p-5 shadow-sm border border-slate-100">
    <h4 class="mb-2 font-semibold text-slate-800">Statusi</h4>
    <form action="{{ route('issues.status.update', $issue) }}" method="POST" class="flex items-center gap-3">
        @csrf
        @method('PATCH')
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['open', 'in_progress', 'closed'] as $status)
                <option value="{{ $status }}" @selected($issue->status === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Perditeso</button>
    </form>
</div>

<div class="grid gap-4 md:grid-cols-2 mb-6">
    @if (auth()->user()->isAdmin())
        <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
            <h5 class="mb-3 font-semibold text-slate-800">Tags</h5>
            <div id="lista-tags" class="mb-3 flex flex-wrap gap-2">
                @foreach ($issue->tags as $tag)
                    <span class="flex items-center gap-1 rounded-full px-3 py-1 text-xs text-white" style="background-color: {{ $tag->color ?? '#999' }}">
                        {{ $tag->name }}
                        <button type="button" class="fshi-tag" data-tag-id="{{ $tag->id }}">×</button>
                    </span>
                @endforeach
            </div>
            <form id="forma-shto-tag" class="flex gap-2">
                <select id="zgjedh-tag" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Zgjidh tag...</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Shto</button>
            </form>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
            <h5 class="mb-3 font-semibold text-slate-800">Anetaret</h5>
            <ul id="lista-anetare" class="mb-3 space-y-2">
                @foreach ($issue->anetaret as $user)
                    <li class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
                        {{ $user->name }}
                        <button type="button" class="fshi-anetar text-red-600 hover:underline text-xs" data-user-id="{{ $user->id }}">Hiq</button>
                    </li>
                @endforeach
            </ul>
            <form id="forma-shto-anetar" class="flex gap-2">
                <select id="zgjedh-anetar" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Zgjidh perdorues...</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Shto</button>
            </form>
        </div>
    @else
        <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
            <h5 class="mb-3 font-semibold text-slate-800">Tags</h5>
            <div class="flex flex-wrap gap-2">
                @foreach ($issue->tags as $tag)
                    <span class="rounded-full px-3 py-1 text-xs text-white" style="background-color: {{ $tag->color ?? '#999' }}">{{ $tag->name }}</span>
                @endforeach
            </div>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
            <h5 class="mb-3 font-semibold text-slate-800">Anetaret</h5>
            <ul class="space-y-2">
                @foreach ($issue->anetaret as $user)
                    <li class="rounded-lg bg-slate-50 px-3 py-2 text-sm">{{ $user->name }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<div class="rounded-xl bg-white p-5 shadow-sm border border-slate-100">
    <h5 class="mb-3 font-semibold text-slate-800">Komentet</h5>

    <form id="forma-koment" class="mb-4 space-y-2">
        <input type="text" id="autori" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Emri yt">
        <div id="gabim-autori" class="text-sm text-red-600"></div>
        <textarea id="teksti-komentit" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Shkruaj nje koment..."></textarea>
        <div id="gabim-teksti" class="text-sm text-red-600"></div>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Komento</button>
    </form>

    <div id="lista-komentet" class="space-y-3"></div>
    <button id="ngarko-me-shume" class="mt-3 rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Ngarko me shume</button>
</div>
@endsection

@push('scripts')
<script>
    window.ISSUE_ID = {{ $issue->id }};
</script>
<script src="{{ asset('js/issue-show.js') }}"></script>
@endpush