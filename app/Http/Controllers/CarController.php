<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Household;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households()->pluck('households.id');
        $cars = Car::whereIn('household_id', $households)->with('household', 'bookings')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $households = Auth::user()->households;
        return view('cars.create', compact('households'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'license_plate' => 'required|string|unique:cars',
            'seats' => 'required|integer|min:1|max:9',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $inHousehold = $user->households()->where('household_id', $validated['household_id'])->exists();
        if (!$inHousehold) {
            return back()->with('error', 'Unauthorized');
        }

        $car = Car::create($validated);

        return redirect()->route('cars.show', $car)->with('success', 'Car added!');
    }

    public function show(Car $car)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $car->household_id)->exists(), 403);
        $car->load('household', 'bookings.user');
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $car->household_id)->exists(), 403);
        $households = Auth::user()->households;
        return view('cars.edit', compact('car', 'households'));
    }

    public function update(Request $request, Car $car)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $car->household_id)->exists(), 403);
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'license_plate' => 'required|string|unique:cars,license_plate,' . $car->id,
            'seats' => 'required|integer|min:1|max:9',
        ]);

        $car->update($validated);

        return redirect()->route('cars.show', $car)->with('success', 'Car updated!');
    }

    public function destroy(Car $car)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if(!$user->households()->where('household_id', $car->household_id)->exists(), 403);
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Car deleted!');
    }
}
