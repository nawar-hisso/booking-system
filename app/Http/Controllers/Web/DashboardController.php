<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HotelService;
use App\Services\RoomService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly HotelService $hotels,
        private readonly RoomService $rooms,
    ) {
    }

    public function index(): View
    {
        return view('dashboard', [
            'totalHotels' => $this->hotels->totalCount(),
            'totalRooms' => $this->rooms->totalCount(),
            'totalAvailable' => $this->rooms->totalAvailableCount(),
        ]);
    }
}
