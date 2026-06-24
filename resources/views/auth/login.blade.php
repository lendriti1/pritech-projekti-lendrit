@extends('layouts.guest')

@section('content')
<h4 class="mb-6 text-xl font-semibold text-slate-800">Hyni ne llogari</h4>

@error('email')
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 border border-red-200">{{ $message }}</div>
@enderror

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 border border-emerald-200">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('login.post') }}" id="forma-login" class="space-y-4">
    @csrf
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" id="input-email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" value="{{ old('email') }}" required>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Fjalekalimi</label>
        <input type="password" name="password" id="input-password" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
    </div>
    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Hyni</button>

    <div class="grid grid-cols-2 gap-3">
        <button type="button" id="btn-demo-login-user" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Demo User</button>
        <button type="button" id="btn-demo-login-admin" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Demo Admin</button>
    </div>
</form>

<p class="mt-6 text-center text-sm text-slate-600">
    Nuk keni llogari? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Regjistrohu</a>
</p>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-demo-login-user').addEventListener('click', () => {
        document.getElementById('input-email').value = 'test@example.com';
        document.getElementById('input-password').value = 'password';
    });

    document.getElementById('btn-demo-login-admin').addEventListener('click', () => {
        document.getElementById('input-email').value = 'admin@example.com';
        document.getElementById('input-password').value = 'password';
    });
</script>
@endpush