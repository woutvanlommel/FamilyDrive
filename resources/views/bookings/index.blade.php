@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Bookings</h1>
        <a href="{{ route('bookings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + New Booking
        </a>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3">
        @php
            $currentStatus    = request('status', 'all');
            $currentHousehold = request('household_id', '');
        @endphp

        <div class="flex gap-1 bg-gray-100 p-1 rounded-lg">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                <a href="?status={{ $value }}{{ $currentHousehold ? '&household_id='.$currentHousehold : '' }}"
                   class="px-3 py-1.5 text-xs font-medium rounded-md transition
                   {{ $currentStatus === $value ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($bookings->pluck('household')->unique('id')->count() > 1)
            <select onchange="window.location='?status={{ $currentStatus }}&household_id='+this.value"
                class="px-3 py-1.5 text-xs font-medium border border-gray-200 rounded-lg bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All households</option>
                @foreach($bookings->pluck('household')->unique('id') as $household)
                    <option value="{{ $household->id }}" {{ $currentHousehold == $household->id ? 'selected' : '' }}>
                        {{ $household->name }}
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    @php
        $filtered = $bookings
            ->when($currentStatus !== 'all', fn($c) => $c->where('status', $currentStatus))
            ->when($currentHousehold, fn($c) => $c->where('household_id', (int)$currentHousehold))
            ->sortByDesc('start_time');

        $upcoming = $filtered->filter(fn($b) => $b->start_time->isFuture());
        $past     = $filtered->filter(fn($b) => $b->start_time->isPast());
    @endphp

    @if($filtered->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="text-gray-500">No bookings found.</p>
            <a href="{{ route('bookings.create') }}" class="text-blue-600 hover:underline text-sm mt-2 inline-block">Create one now</a>
        </div>
    @else

        {{-- Upcoming --}}
        @if($upcoming->isNotEmpty())
            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Upcoming</h2>
                <div class="space-y-2">
                    @foreach($upcoming->sortBy('start_time') as $booking)
                        @include('bookings._card', ['booking' => $booking])
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Past --}}
        @if($past->isNotEmpty())
            <div>
                <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Past</h2>
                <div class="space-y-2 opacity-80">
                    @foreach($past as $booking)
                        @include('bookings._card', ['booking' => $booking])
                    @endforeach
                </div>
            </div>
        @endif

    @endif
</div>
@endsection
