<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\View\View;

class RegionController extends Controller
{
    /**
     * Show the homepage with the first three regions.
     */
    public function home(): View
    {
        return view('welcome', [
            'regions' => Region::orderBy('id')->take(3)->get(),
        ]);
    }

    /**
     * Show all regions, 9 on each page.
     */
    public function index(): View
    {
        return view('regions.index', [
            'regions' => Region::orderBy('name')->paginate(9),
        ]);
    }

    /**
     * Show one region with its 3 newest treks.
     */
    public function show(Region $region): View
    {
        return view('regions.show', [
            'region' => $region,
            'treks' => $region->treks()->with('region')->latest('id')->take(3)->get(),
        ]);
    }
}
