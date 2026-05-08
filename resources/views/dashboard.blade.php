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
                <p class="text-2xl font-bold text-gray-900">{{ $householdsCount }}</p>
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

        <a href="{{ route('bookings.index') }}" class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4 hover:shadow-md transition group">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-200 transition">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $startOfMonth->translatedFormat('F Y') }}
            </h2>
            <div class="flex gap-2">
                <a href="?year={{ $month === 1 ? $year - 1 : $year }}&month={{ $month === 1 ? 12 : $month - 1 }}"
                   class="p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <a href="?year={{ now()->year }}&month={{ now()->month }}"
                   class="px-3 py-1 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition">Today</a>
                <a href="?year={{ $month === 12 ? $year + 1 : $year }}&month={{ $month === 12 ? 1 : $month + 1 }}"
                   class="p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Day headers --}}
        <div class="grid grid-cols-7 border-b border-gray-200">
            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                <div class="py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $day }}</div>
            @endforeach
        </div>

        {{-- Calendar grid --}}
        @php
            $startDay = $startOfMonth->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
            $endDay = $startOfMonth->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
            $currentDay = $startDay->copy();
            $bookingsByDay = $bookings->groupBy(fn($b) => \Illuminate\Support\Carbon::parse($b->start_time)->format('Y-m-d'));
        @endphp

        <div class="grid grid-cols-7">
            @while($currentDay <= $endDay)
                @php
                    $dayKey = $currentDay->format('Y-m-d');
                    $isCurrentMonth = $currentDay->month === $month;
                    $isToday = $currentDay->isToday();
                    $dayBookings = $bookingsByDay->get($dayKey, collect());
                @endphp
                <div class="min-h-24 border-b border-r border-gray-100 p-1.5 {{ !$isCurrentMonth ? 'bg-gray-50' : '' }}">
                    <span class="text-xs font-medium {{ $isToday ? 'bg-blue-600 text-white w-6 h-6 rounded-full flex items-center justify-center' : ($isCurrentMonth ? 'text-gray-900' : 'text-gray-400') }}">
                        {{ $currentDay->day }}
                    </span>
                    <div class="mt-1 space-y-0.5">
                        @foreach($dayBookings->take(3) as $booking)
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="block text-xs px-1.5 py-0.5 rounded truncate
                                {{ $booking->status === 'approved' ? 'bg-green-100 text-green-800' : ($booking->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $booking->car->brand }} {{ $booking->car->model }}
                            </a>
                        @endforeach
                        @if($dayBookings->count() > 3)
                            <span class="text-xs text-gray-400 px-1.5">+{{ $dayBookings->count() - 3 }} more</span>
                        @endif
                    </div>
                </div>
                @php $currentDay->addDay() @endphp
            @endwhile
        </div>
    </div>

</div>
@endsection
