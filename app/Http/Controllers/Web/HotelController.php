<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\IndexHotelRequest;
use App\Http\Requests\Hotel\StoreHotelRequest;
use App\Http\Requests\Hotel\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\HotelService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HotelController extends Controller
{
    public function __construct(private readonly HotelService $hotels)
    {
    }

    public function index(IndexHotelRequest $request): View
    {
        $page = $this->hotels->list(
            city: $request->input('city'),
            rating: $request->integer('rating') ?: null,
            perPage: 10,
        );

        // build a city dropdown from existing data
        $cities = Hotel::query()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('hotels.index', [
            'hotels' => $page,
            'cities' => $cities,
            'filterCity' => $request->input('city'),
            'filterRating' => $request->integer('rating') ?: null,
        ]);
    }

    public function store(StoreHotelRequest $request): RedirectResponse
    {
        $this->hotels->create($request->validated());

        return redirect()
            ->route('hotels.index')
            ->with('status', 'Hotel created.');
    }

    public function edit(Hotel $hotel): View
    {
        return view('hotels.edit', ['hotel' => $hotel]);
    }

    public function update(UpdateHotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $this->hotels->update($hotel, $request->validated());

        return redirect()
            ->route('hotels.index')
            ->with('status', 'Hotel updated.');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $this->hotels->delete($hotel);

        return redirect()
            ->route('hotels.index')
            ->with('status', 'Hotel deleted.');
    }
}
