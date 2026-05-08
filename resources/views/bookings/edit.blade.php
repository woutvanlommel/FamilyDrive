@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('bookings.show', $booking) }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Edit Booking</h1>
    </div>

    <form action="{{ route('bookings.update', $booking) }}" method="POST" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @csrf

        {{-- Step 1: Household --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">1 — Household</p>
            <div class="grid grid-cols-1 sm:grid-cols-{{ $households->count() > 3 ? '2' : $households->count() }} gap-2">
                @foreach($households as $household)
                    <a href="{{ route('bookings.edit', $booking) }}?household_id={{ $household->id }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg border-2 transition
                           {{ $selectedHouseholdId == $household->id ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                            {{ $selectedHouseholdId == $household->id ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-400' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium {{ $selectedHouseholdId == $household->id ? 'text-blue-700' : 'text-gray-700' }}">
                            {{ $household->name }}
                        </span>
                        @if($selectedHouseholdId == $household->id)
                            <svg class="w-4 h-4 text-blue-500 ml-auto shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </a>
                @endforeach
            </div>
            <input type="hidden" name="household_id" value="{{ $selectedHouseholdId ?? '' }}">
            @error('household_id') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
        </div>

        {{-- Step 2: Car --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">2 — Car</p>
            @if($cars->isEmpty())
                <p class="text-sm text-gray-400">No cars in this household.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($cars as $car)
                        <label class="flex items-center gap-3 px-4 py-3 rounded-lg border-2 cursor-pointer transition
                            has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-gray-300 hover:bg-gray-50">
                            <input type="radio" name="car_id" value="{{ $car->id }}"
                                {{ old('car_id', $booking->car_id) == $car->id ? 'checked' : '' }} class="sr-only">
                            <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $car->brand }} {{ $car->model }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $car->license_plate }} &bull; {{ $car->seats }} seats</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            @endif
            @error('car_id') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
        </div>

        {{-- Step 3: Date & Time --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">3 — Date & Time</p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Start <span class="text-red-400">*</span></label>
                    <input type="datetime-local" name="start_time"
                        value="{{ old('start_time', $booking->start_time->format('Y-m-d\TH:i')) }}" required
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('start_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">End <span class="text-red-400">*</span></label>
                    <input type="datetime-local" name="end_time"
                        value="{{ old('end_time', $booking->end_time->format('Y-m-d\TH:i')) }}" required
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Step 4: Reason --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">4 — Reason <span class="text-gray-300 normal-case font-normal">(optional)</span></p>
            <textarea name="reason" rows="3" placeholder="Why do you need the car?"
                class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('reason', $booking->reason) }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 flex justify-between items-center">
            <button type="button" onclick="document.getElementById('delete-form').submit()"
                class="px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition">
                Delete Booking
            </button>
            <div class="flex gap-3">
                <a href="{{ route('bookings.show', $booking) }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-200 rounded-lg transition">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Save Changes
                </button>
            </div>
        </div>
    </form>

    <form id="delete-form" action="{{ route('bookings.destroy', $booking) }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
@endsection
