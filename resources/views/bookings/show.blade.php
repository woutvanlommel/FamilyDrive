@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('bookings.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ $booking->car->brand }} {{ $booking->car->model }}
                </h1>
                <p class="text-sm text-gray-500">{{ $booking->household->name }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-sm {{ $booking->status === 'approved' ? 'text-green-600 bg-green-50' : ($booking->status === 'rejected' ? 'text-red-600 bg-red-50' : 'text-yellow-600 bg-yellow-50') }} px-3 py-1 rounded-full border {{ $booking->status === 'approved' ? 'border-green-200' : ($booking->status === 'rejected' ? 'border-red-200' : 'border-yellow-200') }}">
                {{ ucfirst($booking->status) }}
            </span>
            @if($booking->status === 'pending')
                <a href="{{ route('bookings.edit', $booking) }}" class="px-4 py-2 border border-gray-300 text-sm text-gray-700 rounded-lg hover:bg-gray-50 transition">Edit</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Booking details --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Details</h2>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Booked by</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->user->fullName }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Car</dt>
                    <dd class="mt-0.5">
                        <a href="{{ route('cars.show', $booking->car) }}" class="text-blue-600 hover:underline text-sm">
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Start</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->start_time->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">End</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->end_time->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Duration</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->start_time->diffForHumans($booking->end_time, true) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">License Plate</dt>
                    <dd class="font-mono font-medium text-gray-900 mt-0.5">{{ $booking->car->license_plate }}</dd>
                </div>
                @if($booking->reason)
                    <div class="col-span-2">
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Reason</dt>
                        <dd class="text-gray-700 mt-0.5">{{ $booking->reason }}</dd>
                    </div>
                @endif
            </dl>

            @if($booking->status === 'pending')
                <div class="flex gap-3 mt-6 pt-4 border-t border-gray-100">
                    <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                            Approve
                        </button>
                    </form>
                    <form action="{{ route('bookings.reject', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition">
                            Reject
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Approvals --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Approvals</h2>
            @if($booking->approvals->isEmpty())
                <p class="text-sm text-gray-500">No approvals yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($booking->approvals as $approval)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $approval->user->fullName }}</p>
                                <p class="text-xs text-gray-500">{{ $approval->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs {{ $approval->status === 'approved' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} px-2 py-0.5 rounded-full">
                                {{ $approval->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
