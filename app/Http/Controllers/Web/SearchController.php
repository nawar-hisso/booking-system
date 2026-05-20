<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Services\SearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(private readonly SearchService $search)
    {
    }

    public function index(Request $request): View
    {
        $cities = Hotel::query()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $results = null;
        $criteria = null;

        // run a search only when the form has been submitted
        if ($request->hasAny(['city', 'checkin_date', 'checkout_date', 'guests'])) {
            $criteria = $request->validate([
                'city' => ['required', 'string', 'max:120'],
                'checkin_date' => ['required', 'date', 'after_or_equal:today'],
                'checkout_date' => ['required', 'date', 'after:checkin_date'],
                'guests' => ['required', 'integer', 'min:1', 'max:20'],
            ]);

            $results = $this->search->find($criteria);
        }

        return view('search.index', [
            'cities' => $cities,
            'results' => $results,
            'criteria' => $criteria,
        ]);
    }
}
