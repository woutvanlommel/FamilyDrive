<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HouseholdController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households()->with('users', 'cars', 'bookings')->get();
        return view('households.index', compact('households'));
    }

    public function create()
    {
        return view('households.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'street' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:255',
        ]);

        $household = Household::create($validated);

        /** @var User $user */
        $user = Auth::user();
        $user->households()->attach($household->id, ['role' => 'admin']);

        return redirect()->route('households.show', $household)->with('success', 'Household created!');
    }

    public function show(Household $household)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $household->id)->exists(), 403);
        $household->load('users', 'cars', 'bookings.user');
        return view('households.show', compact('household'));
    }

    public function edit(Household $household)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $household->id)->exists(), 403);
        return view('households.edit', compact('household'));
    }

    public function update(Request $request, Household $household)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $household->id)->exists(), 403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'street' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:255',
        ]);

        $household->update($validated);

        return redirect()->route('households.show', $household)->with('success', 'Household updated!');
    }

    public function destroy(Household $household)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $household->id)->exists(), 403);
        $household->delete();
        return redirect()->route('households.index')->with('success', 'Household deleted!');
    }
}
