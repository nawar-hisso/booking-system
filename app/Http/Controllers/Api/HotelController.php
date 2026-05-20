<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\IndexHotelRequest;
use App\Http\Requests\Hotel\StoreHotelRequest;
use App\Http\Requests\Hotel\UpdateHotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Services\HotelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * @group Hotels
 */
class HotelController extends Controller
{
    public function __construct(private readonly HotelService $hotels)
    {
    }

    /**
     * List hotels.
     *
     * Paginated list with optional filters.
     *
     * @unauthenticated
     *
     * @queryParam city string Filter by city. Example: Paris
     * @queryParam rating integer Filter by exact star rating (1-5). Example: 5
     * @queryParam per_page integer Items per page (max 50). Example: 10
     * @queryParam page integer Page number. Example: 1
     */
    public function index(IndexHotelRequest $request): AnonymousResourceCollection
    {
        $page = $this->hotels->list(
            city: $request->input('city'),
            rating: $request->integer('rating') ?: null,
            perPage: $request->integer('per_page') ?: 10,
        );

        return HotelResource::collection($page);
    }

    /**
     * Create a hotel.
     *
     * @authenticated
     *
     * @bodyParam name string required Hotel name. Example: Eiffel View Hotel
     * @bodyParam city string required City. Example: Paris
     * @bodyParam country string required Country. Example: France
     * @bodyParam rating integer required Star rating from 1 to 5. Example: 5
     *
     * @response 201 {"data": {"id": 1, "name": "Eiffel View Hotel", "city": "Paris", "country": "France", "rating": 5}}
     */
    public function store(StoreHotelRequest $request): JsonResponse
    {
        $hotel = $this->hotels->create($request->validated());

        return (new HotelResource($hotel))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update a hotel.
     *
     * Any subset of fields may be sent.
     *
     * @authenticated
     *
     * @urlParam hotel integer required The hotel id. Example: 1
     * @bodyParam name string Hotel name. Example: Eiffel View Hotel (renamed)
     * @bodyParam city string City. Example: Paris
     * @bodyParam country string Country. Example: France
     * @bodyParam rating integer Star rating from 1 to 5. Example: 5
     */
    public function update(UpdateHotelRequest $request, Hotel $hotel): HotelResource
    {
        $updated = $this->hotels->update($hotel, $request->validated());

        return new HotelResource($updated);
    }

    /**
     * Delete a hotel.
     *
     * Soft-deletes the hotel and its rooms.
     *
     * @authenticated
     *
     * @urlParam hotel integer required The hotel id. Example: 1
     *
     * @response 204 {}
     */
    public function destroy(Hotel $hotel): Response
    {
        $this->hotels->delete($hotel);

        return response()->noContent();
    }
}
