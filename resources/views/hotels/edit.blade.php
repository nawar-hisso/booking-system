@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Edit hotel</h1>
            <a href="{{ route('hotels.index') }}" class="text-sm text-slate-500 no-underline hover:text-indigo-600">Back to list</a>
        </div>

        <form method="POST" action="{{ route('hotels.update', $hotel) }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs text-slate-500">Name</label>
                <input name="name" value="{{ old('name', $hotel->name) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">City</label>
                <input name="city" value="{{ old('city', $hotel->city) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('city')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Country</label>
                <input name="country" value="{{ old('country', $hotel->country) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('country')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500">Rating (1-5)</label>
                <input type="number" name="rating" min="1" max="5" value="{{ old('rating', $hotel->rating) }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-1.5 text-sm">
                @error('rating')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Save changes
                </button>
                <a href="{{ route('hotels.index') }}" class="text-sm text-slate-500 no-underline hover:text-slate-700">Cancel</a>
            </div>
        </form>
    </div>
@endsection
