<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-slate-700">Projekti</label>
    <select name="project_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @foreach ($projektet as $p)
            <option value="{{ $p->id }}" @selected(old('project_id', $selectedProjectId ?? ($issue->project_id ?? null)) == $p->id)>{{ $p->name }}</option>
        @endforeach
    </select>
    @error('project_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-slate-700">Titulli</label>
    <input type="text" name="title" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('title', $issue->title ?? '') }}">
    @error('title')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-slate-700">Pershkrimi</label>
    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $issue->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4 grid grid-cols-3 gap-4">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Statusi</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['open', 'in_progress', 'closed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $issue->status ?? 'open') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Prioriteti</label>
        <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['low', 'medium', 'high'] as $priority)
                <option value="{{ $priority }}" @selected(old('priority', $issue->priority ?? 'medium') === $priority)>{{ $priority }}</option>
            @endforeach
        </select>
        @error('priority')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Afati</label>
        <input type="date" name="due_date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('due_date', isset($issue) ? $issue->due_date?->format('Y-m-d') : '') }}">
        @error('due_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>