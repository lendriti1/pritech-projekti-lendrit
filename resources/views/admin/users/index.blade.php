@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Perdoruesit</h2>

<form method="GET" class="mb-4 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kerko sipas emrit ose email..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Te gjitha</option>
        <option value="pending" @selected(request('status') === 'pending')>Ne pritje</option>
        <option value="approved" @selected(request('status') === 'approved')>Aprovuar</option>
        <option value="rejected" @selected(request('status') === 'rejected')>Refuzuar</option>
    </select>
    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">Filtro</button>
</form>

<div class="overflow-x-auto rounded-xl border border-slate-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Emri</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Roli</th>
                <th class="px-4 py-3">Statusi</th>
                <th class="px-4 py-3">Veprime</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.users.role', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="rounded-lg border border-slate-300 px-2 py-1 text-xs" onchange="this.form.submit()">
                                <option value="user" @selected($user->role === 'user')>User</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium
                            @class([
                                'bg-amber-100 text-amber-700' => $user->status === 'pending',
                                'bg-emerald-100 text-emerald-700' => $user->status === 'approved',
                                'bg-red-100 text-red-700' => $user->status === 'rejected',
                            ])">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 space-x-2">
                        @if ($user->status !== 'approved')
                            <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg bg-emerald-600 px-3 py-1 text-xs text-white hover:bg-emerald-700">Miro</button>
                            </form>
                        @endif
                        @if ($user->status !== 'rejected')
                            <form action="{{ route('admin.users.reject', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg bg-amber-600 px-3 py-1 text-xs text-white hover:bg-amber-700">Refuzo</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('A jeni te sigurt?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg bg-red-600 px-3 py-1 text-xs text-white hover:bg-red-700">Fshi</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection