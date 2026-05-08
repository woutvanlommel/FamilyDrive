<a href="{{ route('bookings.show', $booking) }}"
   class="flex items-center gap-4 bg-white rounded-xl border border-gray-200 px-5 py-4 hover:shadow-md transition group">

    {{-- Date block --}}
    <div class="text-center shrink-0 w-12">
        <p class="text-xs font-medium text-gray-400 uppercase">{{ $booking->start_time->format('M') }}</p>
        <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $booking->start_time->format('d') }}</p>
    </div>

    {{-- Divider --}}
    <div class="w-px h-10 bg-gray-200 shrink-0"></div>

    {{-- Time block --}}
    <div class="shrink-0 text-sm text-gray-600 w-28">
        <p class="font-semibold text-gray-900">{{ $booking->start_time->format('H:i') }} – {{ $booking->end_time->format('H:i') }}</p>
        <p class="text-xs text-gray-400">{{ $booking->start_time->diffForHumans($booking->end_time, true) }}</p>
    </div>

    {{-- Car + household --}}
    <div class="flex-1 min-w-0">
        <p class="font-semibold text-gray-900 group-hover:text-blue-600 transition truncate">
            {{ $booking->car->brand }} {{ $booking->car->model }}
        </p>
        <p class="text-xs text-gray-500 truncate">
            {{ $booking->household->name }} &bull; {{ $booking->user->fullName }}
            @if($booking->reason)
                &bull; {{ Str::limit($booking->reason, 40) }}
            @endif
        </p>
    </div>

    {{-- Status badge --}}
    <div class="shrink-0">
        @if($booking->status === 'approved')
            <span class="inline-flex items-center gap-1 text-xs font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Approved
            </span>
        @elseif($booking->status === 'rejected')
            <span class="inline-flex items-center gap-1 text-xs font-medium text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected
            </span>
        @else
            <span class="inline-flex items-center gap-1 text-xs font-medium text-yellow-700 bg-yellow-50 border border-yellow-200 px-2.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span> Pending
            </span>
        @endif
    </div>

    <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
    </svg>
</a>
