@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Rooms</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-lg bg-white p-6 shadow">
            <form method="GET" action="{{ route('rooms.index') }}" class="mb-4 flex items-end gap-3">
                <div>
                    <label class="block text-xs text-slate-500">Hotel</label>
                    <select name="hotel_id" class="rounded border border-slate-300 px-3 py-1.5 text-sm">
                        <option value="">All hotels</option>
                        @foreach ($hotels as $h)
                            <option value="{{ $h->id }}" @selected($filterHotelId === $h->id)>{{ $h->name }} ({{ $h->city }})</option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Filter</button>
                <a href="{{ route('rooms.index') }}" class="text-xs text-slate-500 hover:underline">Reset</a>
            </form>

            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Name</th>
                        <th>Hotel</th>
                        <th>Price / night</th>
                        <th>Max occ.</th>
                        <th>Available</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr class="border-t border-slate-100">
                            <td class="py-2 font-medium">{{ $room->name }}</td>
                            <td>{{ $room->hotel?->name ?? '—' }}</td>
                            <td>${{ number_format($room->price_per_night, 2) }}</td>
                            <td>{{ $room->max_occupancy }}</td>
                            <td>{{ $room->available_rooms }}</td>
                            <td class="text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('rooms.edit', $room) }}" class="text-xs text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('rooms.destroy', $room) }}"
                                          onsubmit="return confirm('Delete room \'{{ addslashes($room->name) }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 no-underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-slate-400">No rooms yet.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $rooms->withQueryString()->links() }}
            </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-3 text-lg font-semibold">Add room</h2>
            <form method="POST" action="{{ route('rooms.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500">Hotel</label>
                    <select name="hotel_id" required class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                        <option value="">Pick a hotel</option>
                        @foreach ($hotels as $h)
                            <option value="{{ $h->id }}" @selected(old('hotel_id') == $h->id)>{{ $h->name }}</option>
                        @endforeach
                    </select>
                    @error('hotel_id')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Name</label>
                    <input name="name" value="{{ old('name') }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Price per night</label>
                    <input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', '120') }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('price_per_night')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Max occupancy</label>
                    <input type="number" name="max_occupancy" min="1" max="20" value="{{ old('max_occupancy', 2) }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('max_occupancy')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500">Available rooms</label>
                    <input type="number" name="available_rooms" min="0" value="{{ old('available_rooms', 5) }}" required
                           class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @error('available_rooms')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button class="w-full rounded bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Create
                </button>
            </form>
        </div>
    </div>
@endsection
