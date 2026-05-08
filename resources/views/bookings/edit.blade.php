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

    <form action="{{ route('bookings.update', $booking) }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Household</label>
            <select name="household_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($households as $household)
                    <option value="{{ $household->id }}" {{ old('household_id', $booking->household_id) == $household->id ? 'selected' : '' }}>
                        {{ $household->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Car</label>
            <select name="car_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($cars as $car)
                    <option value="{{ $car->id }}" {{ old('car_id', $booking->car_id) == $car->id ? 'selected' : '' }}>
                        {{ $car->brand }} {{ $car->model }} ({{ $car->license_plate }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="start_time"
                    value="{{ old('start_time', $booking->start_time->format('Y-m-d\TH:i')) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="end_time"
                    value="{{ old('end_time', $booking->end_time->format('Y-m-d\TH:i')) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
            <textarea name="reason" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('reason', $booking->reason) }}</textarea>
        </div>

        <div class="flex justify-between pt-2">
            <button type="button" onclick="document.getElementById('delete-form').submit()"
                class="px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition">
                Delete
            </button>
            <div class="flex gap-3">
                <a href="{{ route('bookings.show', $booking) }}" class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">Save Changes</button>
            </div>
        </div>
    </form>

    <form id="delete-form" action="{{ route('bookings.destroy', $booking) }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
@endsection
