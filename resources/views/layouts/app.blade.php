<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pritech Tracker')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-30 w-64 -translate-x-full transform bg-slate-900 text-slate-100 transition-transform duration-200 ease-in-out md:translate-x-0 md:static" id="sidebar">
            <div class="flex h-16 items-center justify-between px-5 border-b border-slate-800">
                <span class="text-lg font-semibold">Pritech Tracker</span>
                <button class="md:hidden text-slate-300" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">✕</button>
            </div>
            <nav class="mt-4 flex flex-col gap-1 px-3">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Dashboard</a>
                <a href="{{ route('projektet.index') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('projektet.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Projektet</a>
                <a href="{{ route('issues.index') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('issues.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Tasks</a>
                <a href="{{ route('tags.index') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('tags.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Tags</a>

                @if (auth()->user()->isAdmin())
                    <div class="mt-4 px-3 text-xs uppercase tracking-wide text-slate-500">Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Admin Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Perdoruesit</a>
                    <a href="{{ route('admin.projektet.create') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 text-slate-300">Krijo Projekt</a>
                    <a href="{{ route('admin.issues.create') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 text-slate-300">Krijo Task</a>
                @endif

                <div class="mt-4 px-3 text-xs uppercase tracking-wide text-slate-500">Llogaria</div>
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-slate-800 {{ request()->routeIs('profile.edit') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Profili</a>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 md:px-6">
                <button class="md:hidden text-slate-600" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">☰</button>
                <div class="flex-1"></div>

                <div class="relative">
                    <button id="notif-button" class="relative rounded-full p-2 hover:bg-slate-100">
                        🔔
                        <span id="notif-badge" class="absolute -top-1 -right-1 hidden rounded-full bg-red-500 px-1.5 text-xs text-white"></span>
                    </button>
                    <div id="notif-dropdown" class="absolute right-0 mt-2 hidden w-72 rounded-lg border border-slate-200 bg-white shadow-lg">
                        <div class="border-b border-slate-100 px-4 py-2 text-sm font-semibold">Njoftimet</div>
                        <div id="notif-list" class="max-h-72 overflow-y-auto"></div>
                    </div>
                </div>

                <div class="ml-4 flex items-center gap-3">
                    <span class="text-sm text-slate-600">{{ auth()->user()->name ?? '' }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-200">Dilni</button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 border border-emerald-200">{{ session('success') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/notifications.js') }}"></script>
    @stack('scripts')
</body>
</html>