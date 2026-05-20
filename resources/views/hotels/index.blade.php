@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-end justify-between gap-4">
        <h1 class="text-2xl font-semibold">Hotels</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-lg bg-white p-6 shadow">
            <form method="GET" action="{{ route('hotels.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs text-slate-500">City</label>
                    <select name="city" class="rounded border border-slate-300 px-3 py-1.5 text-sm">
                        <option value="">All cities</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c }}" @selected($filterCity === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Rating</label>
                    <select name="rating" class="rounded border border-slate-300 px-3 py-1.5 text-sm">
                        <option value="">Any</option>
                        @foreach (range(1, 5) as $r)
                            <option value="{{ $r }}" @selected($filterRating === $r)>{{ $r }} stars</option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Filter</button>
                <a href="{{ route('hotels.index') }}" class="text-xs text-slate-500 hover:underline">Reset</a>
            </form>

            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Name</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Rating</th>
                        <th>Rooms</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hotels as $hotel)
                        <tr class="border-t border-slate-100">
                            <td class="py-2 font-medium">{{ $hotel->name }}</td>
                            <td>{{ $hotel->city }}</td>
                            <td>{{ $hotel->country }}</td>
                            <td>{{ str_repeat('★', $hotel->rating) }}</td>
                            <td>{{ $hotel->rooms_count }}</td>
                            <td class="text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('hotels.edit', $hotel) }}" class="text-xs text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('hotels.destroy', $hotel) }}"
                                          onsubmit="return confirm('Delete hotel \'{{ addslashes($hotel->name) }}\' and all its rooms?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 no-underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-slate-400">No hotels match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $hotels->withQueryString()->links() }}
            </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-3 text-lg font-semibold">Add hotel</h2>
            <form method="POST" action="{{ route('hotels.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500">Name</label>
                    <input name="name" value="{{ old('name') }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">City</label>
                    <input name="city" value="{{ old('city') }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('city')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Country</label>
                    <input name="country" value="{{ old('country') }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('country')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="{{ old('rating', 4) }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('rating')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button class="w-full rounded bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Create
                </button>
            </form>
        </div>
    </div>
@endsection
