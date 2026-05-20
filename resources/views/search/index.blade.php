@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Search availability</h1>

    <div class="rounded-lg bg-white p-6 shadow">
        <form method="GET" action="{{ route('search.index') }}" class="grid gap-3 sm:grid-cols-5">
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500">City</label>
                <input list="city-options" name="city" value="{{ request('city') }}" required placeholder="e.g. Paris"
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                <datalist id="city-options">
                    @foreach ($cities as $c)
                        <option value="{{ $c }}"></option>
                    @endforeach
                </datalist>
                @error('city')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Check-in</label>
                <input type="date" name="checkin_date" value="{{ request('checkin_date') }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('checkin_date')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Check-out</label>
                <input type="date" name="checkout_date" value="{{ request('checkout_date') }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('checkout_date')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Guests</label>
                <input type="number" name="guests" min="1" max="20" value="{{ request('guests', 2) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('guests')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-5">
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Find rooms
                </button>
            </div>
        </form>
    </div>

    @if ($results !== null)
        <div class="mt-8">
            @if ($results->isEmpty())
                <p class="rounded bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    No hotels with available rooms match your search.
                </p>
            @else
                <p class="mb-4 text-sm text-slate-500">
                    {{ $results->count() }} hotel(s) found in {{ $criteria['city'] }} for {{ $criteria['guests'] }} guest(s).
                </p>
                <div class="grid gap-4 lg:grid-cols-2">
                    @foreach ($results as $hotel)
                        <article class="rounded-lg bg-white p-5 shadow">
                            <header class="mb-3 flex items-baseline justify-between">
                                <h2 class="text-lg font-semibold">{{ $hotel->name }}</h2>
                                <span class="text-amber-500">{{ str_repeat('★', $hotel->rating) }}</span>
                            </header>
                            <p class="text-xs text-slate-500">{{ $hotel->city }}, {{ $hotel->country }}</p>

                            <ul class="mt-4 space-y-2">
                                @foreach ($hotel->rooms as $room)
                                    <li class="flex items-center justify-between rounded border border-slate-100 px-3 py-2 text-sm">
                                        <div>
                                            <p class="font-medium">{{ $room->name }}</p>
                                            <p class="text-xs text-slate-500">
                                                fits {{ $room->max_occupancy }} guest(s) ·
                                                {{ $room->available_rooms }} left ·
                                                ${{ number_format((float) $room->price_per_night, 2) }} / night
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-slate-500">{{ $room->nights }} night(s)</p>
                                            <p class="font-semibold text-indigo-600">${{ number_format($room->total_price, 2) }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
@endsection
