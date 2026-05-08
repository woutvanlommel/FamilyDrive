<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $householdIds = $user->households()->pluck('households.id');

        $year = (int) request('year', now()->year);
        $month = (int) request('month', now()->month);

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth();

        $bookings = Booking::whereIn('household_id', $householdIds)
            ->whereBetween('start_time', [$startOfMonth, $endOfMonth])
            ->with('car', 'user', 'household')
            ->get();

        $pendingCount = Booking::whereIn('household_id', $householdIds)->where('status', 'pending')->count();
        $carsCount = $user->households()->with('cars')->get()->pluck('cars')->flatten()->count();
        $householdsCount = $householdIds->count();

        return view('dashboard', compact('bookings', 'pendingCount', 'carsCount', 'householdsCount', 'year', 'month', 'startOfMonth'));
    }
}
