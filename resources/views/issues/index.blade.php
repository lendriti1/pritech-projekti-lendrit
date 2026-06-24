@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Tasks</h2>

<form method="GET" action="{{ route('issues.index') }}" class="mb-4 flex flex-wrap gap-3">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Te gjitha statuset</option>
        @foreach (['open', 'in_progress', 'closed'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
        @endforeach
    </select>
    <select name="priority" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Te gjitha prioritetet</option>
        @foreach (['low', 'medium', 'high'] as $priority)
            <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
        @endforeach
    </select>
    <select name="tag" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Te gjitha tags</option>
        @foreach ($tags as $tag)
            <option value="{{ $tag->id }}" @selected((string) request('tag') === (string) $tag->id)>{{ $tag->name }}</option>
        @endforeach
    </select>
</form>

<div class="mb-4">
    <input type="text" id="kerko-issues" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm md:w-96" placeholder="Kerko sipas titullit ose pershkrimit...">
</div>

<div id="rezultatet-kerkimit" class="mb-4"></div>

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
            @foreach ($issues as $issue)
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
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $issues->links() }}</div>
@endsection

@push('scripts')
<script src="{{ asset('js/issues-search.js') }}"></script>
@endpush