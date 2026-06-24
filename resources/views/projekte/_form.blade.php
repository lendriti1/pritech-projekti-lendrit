<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-slate-700">Emri</label>
    <input type="text" name="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('name', $projekti->name ?? '') }}">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-slate-700">Pershkrimi</label>
    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $projekti->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4 grid grid-cols-2 gap-4">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Data e fillimit</label>
        <input type="date" name="start_date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('start_date', isset($projekti) ? $projekti->start_date?->format('Y-m-d') : '') }}">
        @error('start_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Afati</label>
        <input type="date" name="deadline" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('deadline', isset($projekti) ? $projekti->deadline?->format('Y-m-d') : '') }}">
        @error('deadline')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>