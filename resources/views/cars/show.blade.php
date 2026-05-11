@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('cars.index') }}" class="text-gray-400 hover:text-gray-600 transition mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $car->brand }} {{ $car->model }}</h1>
                <p class="text-sm text-gray-400 mt-0.5">
                    <a href="{{ route('households.show', $car->household) }}" class="hover:text-blue-600 transition">{{ $car->household->name }}</a>
                </p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('bookings.create', ['household_id' => $car->household_id, 'car_id' => $car->id]) }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                Book now
            </a>
            <a href="{{ route('cars.edit', $car) }}"
               class="px-4 py-2 border border-gray-200 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 transition">
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Car detail card --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Details</h2>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">License plate</span>
                    <span class="text-sm font-mono font-semibold text-gray-900 bg-gray-100 px-2.5 py-1 rounded-lg tracking-widest">
                        {{ $car->license_plate }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Brand</span>
                    <span class="text-sm font-medium text-gray-900">{{ $car->brand }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Model</span>
                    <span class="text-sm font-medium text-gray-900">{{ $car->model }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Seats</span>
                    <span class="text-sm font-medium text-gray-900">{{ $car->seats }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-500">Total bookings</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $car->bookings->count() }}</span>
                </div>
            </div>
        </div>

        {{-- Bookings --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Bookings</h2>
                <a href="{{ route('bookings.create') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">+ New</a>
            </div>

            @if($car->bookings->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm text-gray-400">No bookings for this car yet.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($car->bookings->sortByDesc('start_time') as $booking)
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition group">
                            <div class="shrink-0 text-center w-9">
                                <p class="text-xs text-gray-400">{{ $booking->start_time->format('M') }}</p>
                                <p class="text-base font-bold text-gray-900 leading-tight">{{ $booking->start_time->format('d') }}</p>
                            </div>
                            <div class="w-px h-8 bg-gray-100 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition">
                                    {{ $booking->user->fullName }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $booking->start_time->format('H:i') }} → {{ $booking->end_time->format('H:i') }}
                                    &bull; {{ $booking->start_time->diffForHumans($booking->end_time, true) }}
                                </p>
                            </div>
                            @if($booking->status === 'approved')
                                <span class="shrink-0 text-xs font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">Approved</span>
                            @elseif($booking->status === 'rejected')
                                <span class="shrink-0 text-xs font-medium text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">Rejected</span>
                            @else
                                <span class="shrink-0 text-xs font-medium text-yellow-700 bg-yellow-50 border border-yellow-200 px-2.5 py-1 rounded-full">Pending</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
