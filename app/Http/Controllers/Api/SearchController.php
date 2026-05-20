<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchAvailabilityRequest;
use App\Http\Resources\Search\AvailableHotelResource;
use App\Services\SearchService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Search
 */
class SearchController extends Controller
{
    public function __construct(private readonly SearchService $search)
    {
    }

    /**
     * Search availability.
     *
     * Returns hotels in the requested city with rooms that fit the guests and stay window.
     * Each room includes the number of nights and the total price for the stay. Results are
     * cached in Redis for 5 minutes and flushed on any hotel/room create, update, or delete.
     *
     * @unauthenticated
     *
     * @queryParam city string required Target city. Example: Paris
     * @queryParam checkin_date date required ISO date. Must be today or later. Example: 2026-06-01
     * @queryParam checkout_date date required ISO date. Must be after check-in. Example: 2026-06-04
     * @queryParam guests integer required Guest count (1-20). Example: 2
     *
     * @response 200 {
     *   "data": [{
     *     "id": 1,
     *     "name": "Eiffel View Hotel",
     *     "city": "Paris",
     *     "country": "France",
     *     "rating": 5,
     *     "available_rooms": [{
     *       "id": 1,
     *       "name": "King Room",
     *       "price_per_night": 199.99,
     *       "max_occupancy": 2,
     *       "available_rooms": 4,
     *       "nights": 3,
     *       "total_price": 599.97
     *     }]
     *   }]
     * }
     */
    public function index(SearchAvailabilityRequest $request): AnonymousResourceCollection
    {
        $hotels = $this->search->find($request->validated());

        return AvailableHotelResource::collection($hotels);
    }
}
