@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex items-center gap-3">
        <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $user->fullName }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Profile --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex flex-col items-center text-center mb-4">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-xl font-bold mb-3">
                    {{ substr($user->name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                </div>
                <h2 class="font-semibold text-gray-900">{{ $user->fullName }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
            <dl class="space-y-3 border-t border-gray-100 pt-4">
                @if($user->phone)
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Phone</dt>
                        <dd class="text-sm text-gray-900 mt-0.5">{{ $user->phone }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs text-gray-500 uppercase tracking-wide">Member since</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">{{ $user->created_at->format('d M Y') }}</dd>
                </div>
            </dl>

            <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Households</p>
                @foreach($user->households as $household)
                    <a href="{{ route('households.show', $household) }}" class="flex items-center justify-between hover:bg-gray-50 rounded-lg p-2 -mx-2 transition">
                        <span class="text-sm text-gray-900">{{ $household->name }}</span>
                        <span class="text-xs {{ $household->pivot->role === 'admin' ? 'text-blue-600 bg-blue-50' : 'text-gray-500 bg-gray-100' }} px-2 py-0.5 rounded-full">
                            {{ $household->pivot->role }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Bookings --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Bookings</h2>
            @if($user->bookings->isEmpty())
                <p class="text-sm text-gray-500">No bookings yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($user->bookings->sortByDesc('start_time') as $booking)
                        <a href="{{ route('bookings.show', $booking) }}" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition border border-gray-100">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $booking->car->brand }} {{ $booking->car->model }}</p>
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
