@extends('layouts.guest')

@section('content')
<h4 class="mb-6 text-xl font-semibold text-slate-800">Krijo llogari</h4>

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 border border-red-200">
        <ul class="list-disc pl-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.post') }}" class="space-y-4">
    @csrf
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Emri</label>
        <input type="text" name="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('name') }}" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('email') }}" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Fjalekalimi</label>
        <input type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Konfirmo Fjalekalimin</label>
        <input type="password" name="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
    </div>
    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Regjistrohu</button>
</form>

<p class="mt-6 text-center text-sm text-slate-600">
    Keni llogari? <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">Hyni</a>
</p>
@endsection