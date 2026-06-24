<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pritech Tracker')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-slate-800">Pritech Tracker</a>
        </div>
        <div class="rounded-2xl bg-white p-8 shadow-sm border border-slate-200">
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>