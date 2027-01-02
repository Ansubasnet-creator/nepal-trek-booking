<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionController extends Controller
{
    /**
     * Show all regions, 10 on each page.
     */
    public function index(): View
    {
        return view('admin.regions.index', [
            'regions' => Region::orderBy('name')->paginate(10),
        ]);
    }

    /**
     * Show the form for a new region.
     */
    public function create(): View
    {
        return view('admin.regions.form', ['region' => new Region]);
    }

    /**
     * Save a new region.
     */
    public function store(Request $request): RedirectResponse
    {
        $region = Region::create($this->validated($request, new Region));

        return redirect()->route('admin.regions.index')->with('status', "{$region->name} was added.");
    }

    /**
     * Show the same form, filled in with an existing region.
     */
    public function edit(Region $region): View
    {
        return view('admin.regions.form', ['region' => $region]);
    }

    /**
     * Save the changes to a region.
     */
    public function update(Request $request, Region $region): RedirectResponse
    {
        $region->update($this->validated($request, $region));

        return redirect()->route('admin.regions.index')->with('status', "{$region->name} was saved.");
    }

    /**
     * Delete a region, but only if no agency has a trek there.
     */
    public function destroy(Region $region): RedirectResponse
    {
        if ($region->treks()->exists()) {
            return back()->withErrors([
                'region' => "{$region->name} still has treks, so it can't be deleted.",
            ]);
        }

        $region->delete();

        return redirect()->route('admin.regions.index')->with('status', "{$region->name} was deleted.");
    }

    /**
     * Check the form. Adding and editing use the same rules.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, Region $region): array
    {
        return $request->validate([
            // Two regions can't share a name, but a region can keep its own
            'name' => ['required', 'string', 'max:60', Rule::unique('regions')->ignore($region)],
            'description' => ['required', 'string', 'max:300'],
            'main_stop' => ['required', 'string', 'max:40'],
            'altitude' => ['required', 'integer', 'between:1,8849'],
            'min_days' => ['required', 'integer', 'between:1,60'],
            'max_days' => ['required', 'integer', 'between:1,60', 'gte:min_days'],
        ]);
    }
}
