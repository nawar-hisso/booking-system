@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Dashboard</h1>

    <div class="grid gap-4 sm:grid-cols-3">
        <a href="{{ route('hotels.index') }}"
           class="no-underline block rounded-lg bg-white p-6 shadow transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm text-slate-500">Total hotels</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-600 hover:text-indigo-700">{{ $totalHotels }}</p>
        </a>

        <a href="{{ route('rooms.index') }}"
           class="no-underline block rounded-lg bg-white p-6 shadow transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm text-slate-500">Total rooms</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-600 hover:text-indigo-700">{{ $totalRooms }}</p>
        </a>

        <a href="{{ route('search.index') }}"
           class="no-underline block rounded-lg bg-white p-6 shadow transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm text-slate-500">Available rooms in stock</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-600 hover:text-indigo-700">{{ $totalAvailable }}</p>
        </a>
    </div>

    <div class="mt-8 rounded-lg bg-white p-6 shadow">
        <h2 class="mb-2 text-lg font-semibold">Quick links</h2>
        <ul class="list-disc space-y-1 pl-5 text-sm text-indigo-600">
            <li><a href="{{ route('hotels.index') }}" class="hover:underline">Manage hotels</a></li>
            <li><a href="{{ route('rooms.index') }}" class="hover:underline">Manage rooms</a></li>
            <li><a href="{{ route('search.index') }}" class="hover:underline">Search availability</a></li>
        </ul>
    </div>
@endsection
