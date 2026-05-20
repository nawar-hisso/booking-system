<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Room\StoreRoomRequest;
use App\Http\Requests\Room\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * @group Rooms
 */
class RoomController extends Controller
{
    public function __construct(private readonly RoomService $rooms)
    {
    }

    /**
     * Create a room.
     *
     * @authenticated
     *
     * @bodyParam hotel_id integer required Owning hotel id. Example: 1
     * @bodyParam name string required Room name. Example: King Room
     * @bodyParam price_per_night numeric required Price per night. Example: 199.99
     * @bodyParam max_occupancy integer required Max guests (1-20). Example: 2
     * @bodyParam available_rooms integer required How many of this room are currently available. Example: 5
     *
     * @response 201 {"data": {"id": 1, "hotel_id": 1, "name": "King Room", "price_per_night": 199.99, "max_occupancy": 2, "available_rooms": 5}}
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $room = $this->rooms->create($request->validated());

        return (new RoomResource($room))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update a room.
     *
     * Any subset of fields may be sent.
     *
     * @authenticated
     *
     * @urlParam room integer required The room id. Example: 1
     * @bodyParam hotel_id integer Owning hotel id. Example: 1
     * @bodyParam name string Room name. Example: King Room (renamed)
     * @bodyParam price_per_night numeric Price per night. Example: 219.50
     * @bodyParam max_occupancy integer Max guests (1-20). Example: 3
     * @bodyParam available_rooms integer How many of this room are currently available. Example: 4
     */
    public function update(UpdateRoomRequest $request, Room $room): RoomResource
    {
        $updated = $this->rooms->update($room, $request->validated());

        return new RoomResource($updated);
    }

    /**
     * Delete a room.
     *
     * Soft-deletes the room.
     *
     * @authenticated
     *
     * @urlParam room integer required The room id. Example: 1
     *
     * @response 204 {}
     */
    public function destroy(Room $room): Response
    {
        $this->rooms->delete($room);

        return response()->noContent();
    }
}
