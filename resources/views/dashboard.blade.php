@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Welcome back, {{ Auth::user()->fullName }}</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + New Booking
        </a>
    </div>

    {{-- Quick stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('households.index') }}" class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4 hover:shadow-md transition group">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $households->count() }}</p>
                <p class="text-sm text-gray-500">Households</p>
            </div>
        </a>

        <a href="{{ route('cars.index') }}" class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4 hover:shadow-md transition group">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-200 transition">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1M13 16H9m4 0H9m-5 0H3m16-10h1a1 1 0 011 1v4a1 1 0 01-1 1h-1m0 0l-1.5 4M3 7l1.5 9" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $carsCount }}</p>
                <p class="text-sm text-gray-500">Cars</p>
            </div>
        </a>

        <a href="{{ route('bookings.index') }}?status=pending" class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4 hover:shadow-md transition group">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-200 transition">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingCount }}</p>
                <p class="text-sm text-gray-500">Pending approvals</p>
            </div>
        </a>
    </div>

    {{-- Calendar --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        {{-- Calendar header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $startOfMonth->format('F Y') }}
            </h2>

            {{-- Household filter (only shown when user has multiple households) --}}
            @if($households->count() > 1)
                <div class="flex flex-wrap gap-2">
                    <a href="?year={{ $year }}&month={{ $month }}"
                       class="px-3 py-1 rounded-full text-xs font-medium transition {{ !$selectedHouseholdId ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        All
                    </a>
                    @foreach($households as $household)
                        <a href="?year={{ $year }}&month={{ $month }}&household_id={{ $household->id }}"
                           class="px-3 py-1 rounded-full text-xs font-medium transition {{ $selectedHouseholdId == $household->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $household->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Month navigation --}}
            <div class="flex items-center gap-1">
                <a href="?year={{ $month === 1 ? $year - 1 : $year }}&month={{ $month === 1 ? 12 : $month - 1 }}{{ $selectedHouseholdId ? '&household_id='.$selectedHouseholdId : '' }}"
                   class="p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <a href="?year={{ now()->year }}&month={{ now()->month }}{{ $selectedHouseholdId ? '&household_id='.$selectedHouseholdId : '' }}"
                   class="px-3 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition">Today</a>
                <a href="?year={{ $month === 12 ? $year + 1 : $year }}&month={{ $month === 12 ? 1 : $month + 1 }}{{ $selectedHouseholdId ? '&household_id='.$selectedHouseholdId : '' }}"
                   class="p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Day headers --}}
        <div class="grid grid-cols-7 border-b border-gray-200 bg-gray-50">
            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                <div class="py-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ $day }}</div>
            @endforeach
        </div>

        {{-- Calendar grid --}}
        @php
            $startDay = $startOfMonth->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
            $endDay   = $startOfMonth->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
            $cursor   = $startDay->copy();
            $bookingsByDay = $bookings->groupBy(fn($b) => $b->start_time->format('Y-m-d'));

            $carColors = ['bg-indigo-100 text-indigo-800 border-indigo-200', 'bg-pink-100 text-pink-800 border-pink-200', 'bg-teal-100 text-teal-800 border-teal-200', 'bg-orange-100 text-orange-800 border-orange-200', 'bg-purple-100 text-purple-800 border-purple-200', 'bg-cyan-100 text-cyan-800 border-cyan-200'];
            $carColorMap = [];
            $colorIndex  = 0;
        @endphp

        <div class="grid grid-cols-7">
            @while($cursor <= $endDay)
                @php
                    $dayKey      = $cursor->format('Y-m-d');
                    $inMonth     = $cursor->month === $month;
                    $isToday     = $cursor->isToday();
                    $isWeekend   = $cursor->isWeekend();
                    $dayBookings = $bookingsByDay->get($dayKey, collect())->sortBy('start_time');
                @endphp

                <div class="min-h-28 border-b border-r border-gray-100 p-1.5 {{ !$inMonth ? 'bg-gray-50/60' : ($isWeekend ? 'bg-blue-50/30' : '') }}">
                    {{-- Day number --}}
                    <div class="flex justify-end mb-1">
                        <span class="text-xs font-semibold w-6 h-6 flex items-center justify-center rounded-full
                            {{ $isToday ? 'bg-blue-600 text-white' : ($inMonth ? 'text-gray-700' : 'text-gray-300') }}">
                            {{ $cursor->day }}
                        </span>
                    </div>

                    {{-- Bookings --}}
                    <div class="space-y-0.5">
                        @foreach($dayBookings->take(3) as $booking)
                            @php
                                $carId = $booking->car_id;
                                if (!isset($carColorMap[$carId])) {
                                    $carColorMap[$carId] = $carColors[$colorIndex % count($carColors)];
                                    $colorIndex++;
                                }
                                $colorClass = $carColorMap[$carId];
                            @endphp
                            <a href="{{ route('bookings.show', $booking) }}"
                               title="{{ $booking->car->brand }} {{ $booking->car->model }} — {{ $booking->user->fullName }}&#10;{{ $booking->start_time->format('H:i') }} → {{ $booking->end_time->format('H:i') }}&#10;{{ ucfirst($booking->status) }}"
                               class="group flex items-center gap-1 text-xs px-1.5 py-0.5 rounded border {{ $colorClass }} hover:opacity-80 transition truncate">
                                <span class="font-semibold shrink-0">{{ $booking->start_time->format('H:i') }}</span>
                                <span class="truncate">{{ $booking->car->brand }} {{ $booking->car->model }}</span>
                                @if($booking->status === 'pending')
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 shrink-0 ml-auto"></span>
                                @elseif($booking->status === 'rejected')
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 shrink-0 ml-auto"></span>
                                @endif
                            </a>
                        @endforeach
                        @if($dayBookings->count() > 3)
                            <a href="{{ route('bookings.index') }}" class="block text-xs text-gray-400 px-1.5 hover:text-blue-600 transition">
                                +{{ $dayBookings->count() - 3 }} more
                            </a>
                        @endif
                    </div>
                </div>

                @php $cursor->addDay() @endphp
            @endwhile
        </div>

        {{-- Legend --}}
        @if($carColorMap)
            <div class="px-6 py-3 border-t border-gray-100 bg-gray-50 flex flex-wrap gap-4 text-xs text-gray-500">
                <span class="font-medium text-gray-600">Cars:</span>
                @foreach($bookings->unique('car_id') as $booking)
                    @if(isset($carColorMap[$booking->car_id]))
                        <span class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded {{ explode(' ', $carColorMap[$booking->car_id])[0] }} border {{ explode(' ', $carColorMap[$booking->car_id])[2] }}"></span>
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                        </span>
                    @endif
                @endforeach
                <span class="ml-4 flex items-center gap-3">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Pending</span>
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected</span>
                </span>
            </div>
        @endif
    </div>

</div>
@endsection
