<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Trek;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrekController extends Controller
{
    /**
     * Show all treks, newest first, 9 on each page. Visitors can pick one region.
     */
    public function index(Request $request): View
    {
        $regionId = $request->integer('region');

        return view('treks.index', [
            'regions' => Region::orderBy('name')->get(),
            'regionId' => $regionId,
            'treks' => Trek::with(['region', 'agency'])
                ->when($regionId, fn ($query) => $query->where('region_id', $regionId))
                ->latest('id')
                ->paginate(9)
                ->withQueryString(),
        ]);
    }

    /**
     * Show one trek.
     */
    public function show(Trek $trek): View
    {
        return view('treks.show', ['trek' => $trek]);
    }
}
