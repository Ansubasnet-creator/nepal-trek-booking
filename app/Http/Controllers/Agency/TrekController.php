<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Trek;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrekController extends Controller
{
    /**
     * Show the treks of the agency that is logged in, 10 on each page.
     */
    public function index(Request $request): View
    {
        return view('agency.treks.index', [
            'treks' => $request->user()->treks()->with('region')->latest('id')->paginate(10),
        ]);
    }

    /**
     * Show the form for a new trek.
     */
    public function create(): View
    {
        return $this->form(new Trek);
    }

    /**
     * Save a new trek. It always belongs to the agency that is logged in.
     */
    public function store(Request $request): RedirectResponse
    {
        $trek = $request->user()->treks()->create($this->validated($request));

        return redirect()->route('agency.treks.index')->with('status', "{$trek->title} was added.");
    }

    /**
     * Show the same form, filled in with an existing trek.
     */
    public function edit(Trek $trek): View
    {
        Gate::authorize('change-trek', $trek);

        return $this->form($trek);
    }

    /**
     * Save the changes to a trek.
     */
    public function update(Request $request, Trek $trek): RedirectResponse
    {
        Gate::authorize('change-trek', $trek);

        $trek->update($this->validated($request));

        return redirect()->route('agency.treks.index')->with('status', "{$trek->title} was saved.");
    }

    /**
     * Delete a trek.
     */
    public function destroy(Trek $trek): RedirectResponse
    {
        Gate::authorize('change-trek', $trek);

        $trek->delete();

        return redirect()->route('agency.treks.index')->with('status', "{$trek->title} was deleted.");
    }

    /**
     * Adding and editing use the same form.
     */
    private function form(Trek $trek): View
    {
        return view('agency.treks.form', [
            'trek' => $trek,
            'regions' => Region::orderBy('name')->get(),
        ]);
    }

    /**
     * Check the form. Adding and editing use the same rules.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'description' => ['required', 'string', 'max:2000'],
            'difficulty' => ['required', Rule::in(Trek::DIFFICULTIES)],
            'days' => ['required', 'integer', 'between:1,60'],
            'price' => ['required', 'integer', 'between:1,10000000'],
        ], [], ['region_id' => 'region']);
    }
}
