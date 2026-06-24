@extends('layouts.app')

@section('content')
<h2 class="mb-6 text-2xl font-bold text-slate-800">Edito Projektin</h2>

<div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm border border-slate-100">
    <form method="POST" action="{{ route('admin.projektet.update', $projekti) }}">
        @csrf
        @method('PUT')
        @include('projekte._form')
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Perditeso</button>
    </form>
</div>
@endsection