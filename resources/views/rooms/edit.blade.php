@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Edit room</h1>
            <a href="{{ route('rooms.index') }}" class="text-sm text-slate-500 no-underline hover:text-indigo-600">Back to list</a>
        </div>

        <form method="POST" action="{{ route('rooms.update', $room) }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs text-slate-500">Hotel</label>
                <select name="hotel_id" required class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                    @foreach ($hotels as $h)
                        <option value="{{ $h->id }}" @selected(old('hotel_id', $room->hotel_id) == $h->id)>{{ $h->name }} ({{ $h->city }})</option>
                    @endforeach
                </select>
                @error('hotel_id')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Name</label>
                <input name="name" value="{{ old('name', $room->name) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Price per night</label>
                <input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('price_per_night')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Max occupancy</label>
                <input type="number" name="max_occupancy" min="1" max="20" value="{{ old('max_occupancy', $room->max_occupancy) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('max_occupancy')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Available rooms</label>
                <input type="number" name="available_rooms" min="0" value="{{ old('available_rooms', $room->available_rooms) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('available_rooms')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Save changes
                </button>
                <a href="{{ route('rooms.index') }}" class="text-sm text-slate-500 no-underline hover:text-slate-700">Cancel</a>
            </div>
        </form>
    </div>
@endsection
