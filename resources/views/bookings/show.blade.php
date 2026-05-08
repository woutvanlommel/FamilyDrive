@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('bookings.index') }}" class="text-gray-400 hover:text-gray-600 transition mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $booking->car->brand }} {{ $booking->car->model }}</h1>
                <p class="text-sm text-gray-400 mt-0.5">{{ $booking->household->name }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if($booking->status === 'approved')
                <span class="inline-flex items-center gap-1.5 text-sm font-medium text-green-700 bg-green-50 border border-green-200 px-3 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Approved
                </span>
            @elseif($booking->status === 'rejected')
                <span class="inline-flex items-center gap-1.5 text-sm font-medium text-red-700 bg-red-50 border border-red-200 px-3 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Rejected
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 text-sm font-medium text-yellow-700 bg-yellow-50 border border-yellow-200 px-3 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> Pending
                </span>
            @endif
            @if($booking->status === 'pending')
                <a href="{{ route('bookings.edit', $booking) }}"
                   class="px-3 py-1.5 border border-gray-200 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 transition">
                    Edit
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Booking details --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Booking details</h2>
            </div>

            {{-- Time block --}}
            <div class="px-5 py-5 border-b border-gray-100 flex items-center gap-6">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-1">Start</p>
                    <p class="text-lg font-bold text-gray-900">{{ $booking->start_time->format('H:i') }}</p>
                    <p class="text-sm text-gray-500">{{ $booking->start_time->format('d M Y') }}</p>
                </div>
                <div class="flex-1 flex items-center gap-2">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <span class="text-xs text-gray-400 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full whitespace-nowrap">
                        {{ $booking->start_time->diffForHumans($booking->end_time, true) }}
                    </span>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-1">End</p>
                    <p class="text-lg font-bold text-gray-900">{{ $booking->end_time->format('H:i') }}</p>
                    <p class="text-sm text-gray-500">{{ $booking->end_time->format('d M Y') }}</p>
                </div>
            </div>

            {{-- Info rows --}}
            <div class="divide-y divide-gray-50">
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="text-sm text-gray-500">Booked by</span>
                    <span class="text-sm font-medium text-gray-900">{{ $booking->user->fullName }}</span>
                </div>
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="text-sm text-gray-500">Car</span>
                    <a href="{{ route('cars.show', $booking->car) }}" class="text-sm font-medium text-blue-600 hover:underline">
                        {{ $booking->car->brand }} {{ $booking->car->model }}
                    </a>
                </div>
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="text-sm text-gray-500">License plate</span>
                    <span class="text-sm font-mono font-semibold text-gray-900 bg-gray-100 px-2 py-0.5 rounded-md tracking-widest">
                        {{ $booking->car->license_plate }}
                    </span>
                </div>
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="text-sm text-gray-500">Household</span>
                    <a href="{{ route('households.show', $booking->household) }}" class="text-sm font-medium text-blue-600 hover:underline">
                        {{ $booking->household->name }}
                    </a>
                </div>
                @if($booking->reason)
                    <div class="px-5 py-3">
                        <span class="text-sm text-gray-500 block mb-1">Reason</span>
                        <p class="text-sm text-gray-700">{{ $booking->reason }}</p>
                    </div>
                @endif
            </div>

            {{-- Approve / Reject --}}
            @if($booking->status === 'pending')
                <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex gap-3">
                    <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition">
                            Approve
                        </button>
                    </form>
                    <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 bg-white text-red-600 text-sm font-semibold rounded-lg border border-red-200 hover:bg-red-50 transition">
                            Reject
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Approvals sidebar --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Approvals</h2>
            </div>

            @if($booking->approvals->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400">No action yet.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($booking->approvals as $approval)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                    {{ $approval->status === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                    {{ substr($approval->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $approval->user->fullName }}</p>
                                    <p class="text-xs text-gray-400">{{ $approval->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-medium shrink-0
                                {{ $approval->status === 'approved' ? 'text-green-600' : 'text-red-600' }}">
                                {{ ucfirst($approval->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
