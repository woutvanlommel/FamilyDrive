@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('cars.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $car->brand }} {{ $car->model }}</h1>
                <p class="text-sm text-gray-500">{{ $car->household->name }}</p>
            </div>
        </div>
        <a href="{{ route('cars.edit', $car) }}" class="px-4 py-2 border border-gray-300 text-sm text-gray-700 rounded-lg hover:bg-gray-50 transition">
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Car details --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Details</h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">License Plate</dt>
                    <dd class="font-mono font-medium text-gray-900 mt-0.5">{{ $car->license_plate }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Seats</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $car->seats }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Household</dt>
                    <dd class="mt-0.5">
                        <a href="{{ route('households.show', $car->household) }}" class="text-blue-600 hover:underline text-sm">
                            {{ $car->household->name }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Total Bookings</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $car->bookings->count() }}</dd>
                </div>
            </dl>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <a href="{{ route('bookings.create') }}?car_id={{ $car->id }}"
                   class="block w-full text-center py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                    Book this car
                </a>
            </div>
        </div>

        {{-- Bookings --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Bookings</h2>
            @if($car->bookings->isEmpty())
                <p class="text-sm text-gray-500">No bookings yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($car->bookings->sortByDesc('start_time') as $booking)
                        <a href="{{ route('bookings.show', $booking) }}" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition border border-gray-100">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $booking->user->fullName }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $booking->start_time->format('d M Y, H:i') }} &rarr; {{ $booking->end_time->format('H:i') }}
                                </p>
                            </div>
                            <span class="text-xs {{ $booking->status === 'approved' ? 'text-green-600 bg-green-50' : ($booking->status === 'rejected' ? 'text-red-600 bg-red-50' : 'text-yellow-600 bg-yellow-50') }} px-2 py-1 rounded-full">
                                {{ $booking->status }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
