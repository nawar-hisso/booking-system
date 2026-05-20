<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Room\StoreRoomRequest;
use App\Http\Requests\Room\UpdateRoomRequest;
use App\Models\Hotel;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(private readonly RoomService $rooms)
    {
    }

    public function index(Request $request): View
    {
        $page = $this->rooms->list(
            hotelId: $request->integer('hotel_id') ?: null,
            perPage: 10,
        );

        $hotels = Hotel::query()->orderBy('name')->get(['id', 'name', 'city']);

        return view('rooms.index', [
            'rooms' => $page,
            'hotels' => $hotels,
            'filterHotelId' => $request->integer('hotel_id') ?: null,
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $this->rooms->create($request->validated());

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room created.');
    }

    public function edit(Room $room): View
    {
        $hotels = Hotel::query()->orderBy('name')->get(['id', 'name', 'city']);

        return view('rooms.edit', ['room' => $room, 'hotels' => $hotels]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $this->rooms->update($room, $request->validated());

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->rooms->delete($room);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room deleted.');
    }
}
