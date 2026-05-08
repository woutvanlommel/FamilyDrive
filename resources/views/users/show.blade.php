@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">

    <div class="flex items-center gap-3">
        <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-gray-600 transition mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $user->fullName }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Profile card --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex flex-col items-center text-center px-5 py-8 border-b border-gray-100">
                <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xl font-bold mb-3">
                    {{ substr($user->name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                </div>
                <h2 class="font-semibold text-gray-900 text-base">{{ $user->fullName }}</h2>
                <p class="text-sm text-gray-400 mt-0.5">{{ $user->email }}</p>
                @if($user->phone)
                    <p class="text-sm text-gray-400 mt-0.5">{{ $user->phone }}</p>
                @endif
                <p class="text-xs text-gray-300 mt-3">Member since {{ $user->created_at->format('M Y') }}</p>
            </div>

            <div class="p-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Households</p>
                <div class="space-y-1">
                    @foreach($user->households as $household)
                        <a href="{{ route('households.show', $household) }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-50 transition group">
                            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition truncate">{{ $household->name }}</span>
                            <span class="text-xs font-medium shrink-0 ml-2
                                {{ $household->pivot->role === 'admin' ? 'text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full' : 'text-gray-400' }}">
                                {{ ucfirst($household->pivot->role) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bookings --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-gray-900">Bookings</h2>
                <span class="text-xs text-gray-400">{{ $user->bookings->count() }} total</span>
            </div>

            @if($user->bookings->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm text-gray-400">No bookings yet.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($user->bookings->sortByDesc('start_time') as $booking)
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition group">
                            <div class="shrink-0 text-center w-9">
                                <p class="text-xs text-gray-400">{{ $booking->start_time->format('M') }}</p>
                                <p class="text-base font-bold text-gray-900 leading-tight">{{ $booking->start_time->format('d') }}</p>
                            </div>
                            <div class="w-px h-8 bg-gray-100 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate group-hover:text-blue-600 transition">
                                    {{ $booking->car->brand }} {{ $booking->car->model }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $booking->start_time->format('H:i') }} → {{ $booking->end_time->format('H:i') }}
                                    &bull; {{ $booking->household->name }}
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
