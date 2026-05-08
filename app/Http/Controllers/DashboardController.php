<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $households = $user->households()->get();
        $householdIds = $households->pluck('id');

        $year = (int) request('year', now()->year);
        $month = (int) request('month', now()->month);
        $selectedHouseholdId = request('household_id');

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth();

        $query = Booking::whereIn('household_id', $selectedHouseholdId ? [$selectedHouseholdId] : $householdIds)
            ->whereBetween('start_time', [$startOfMonth, $endOfMonth])
            ->with('car', 'user', 'household');

        $bookings = $query->get();

        $pendingCount = Booking::whereIn('household_id', $householdIds)->where('status', 'pending')->count();
        $carsCount = $user->households()->with('cars')->get()->pluck('cars')->flatten()->count();

        return view('dashboard', compact(
            'bookings', 'pendingCount', 'carsCount',
            'households', 'selectedHouseholdId',
            'year', 'month', 'startOfMonth'
        ));
    }
}
