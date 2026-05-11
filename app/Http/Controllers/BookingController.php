<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households()->pluck('households.id');
        $bookings = Booking::whereIn('household_id', $households)->with('car', 'user', 'household')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $households = Auth::user()->households;
        $selectedHouseholdId = request('household_id');
        $selectedCarId = request('car_id');
        $cars = $selectedHouseholdId
            ? Car::where('household_id', $selectedHouseholdId)->get()
            : collect();
        return view('bookings.create', compact('cars', 'households', 'selectedHouseholdId', 'selectedCarId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'car_id' => 'required|exists:cars,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'reason' => 'nullable|string|max:500',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $inHousehold = $user->households()->where('household_id', $validated['household_id'])->exists();
        if (!$inHousehold) {
            return back()->with('error', 'Unauthorized');
        }

        $overlap = Booking::where('car_id', $validated['car_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors(['car_id' => 'This car is already booked during the selected time.']);
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        $booking = Booking::create($validated);

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking created! Awaiting approval.');
    }

    public function show(Booking $booking)
    {
        $booking->load('car', 'user', 'household', 'approvals.user');
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households;
        $selectedHouseholdId = request('household_id', $booking->household_id);
        $cars = Car::where('household_id', $selectedHouseholdId)->get();
        return view('bookings.edit', compact('booking', 'cars', 'households', 'selectedHouseholdId'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'car_id' => 'required|exists:cars,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'reason' => 'nullable|string|max:500',
        ]);

        $overlap = Booking::where('car_id', $validated['car_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('id', '!=', $booking->id)
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors(['car_id' => 'This car is already booked during the selected time.']);
        }

        $booking->update($validated);

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking updated!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted!');
    }
}
