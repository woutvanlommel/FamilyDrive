@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('households.index') }}" class="text-gray-400 hover:text-gray-600 transition mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $household->name }}</h1>
                @if($household->street)
                    <p class="text-sm text-gray-400 mt-0.5">
                        {{ $household->street }}, {{ $household->postal_code }} {{ $household->city }}, {{ $household->country }}
                    </p>
                @endif
            </div>
        </div>
        <a href="{{ route('households.edit', $household) }}"
           class="shrink-0 px-4 py-2 border border-gray-200 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 transition">
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Members --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Members</h2>
                <span class="text-xs font-medium bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $household->users->count() }}</span>
            </div>

            <div class="divide-y divide-gray-50">
                @foreach($household->users as $member)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                {{ $member->pivot->role === 'admin' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ substr($member->name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $member->fullName }}</p>
                                <p class="text-xs text-gray-400">{{ $member->email }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium shrink-0
                            {{ $member->pivot->role === 'admin' ? 'text-blue-600' : 'text-gray-400' }}">
                            {{ ucfirst($member->pivot->role) }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Add member</p>
                <form action="{{ route('users.add-to-household') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="household_id" value="{{ $household->id }}">
                    <input type="email" name="email" placeholder="Email address" required
                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex gap-2">
                        <select name="role"
                            class="flex-1 px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                        </select>
                        <button type="submit"
                            class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition">
                            Add
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cars --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Cars</h2>
                <a href="{{ route('cars.create') }}"
                   class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">+ Add car</a>
            </div>

            @if($household->cars->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400">No cars yet.</p>
                    <a href="{{ route('cars.create') }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Add the first one</a>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($household->cars as $car)
                        <a href="{{ route('cars.show', $car) }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition group">
                            <div class="w-9 h-9 bg-green-50 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-green-100 transition">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition">
                                    {{ $car->brand }} {{ $car->model }}
                                </p>
                                <p class="text-xs text-gray-400 font-mono">{{ $car->license_plate }} &bull; {{ $car->seats }} seats</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-400 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent bookings --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Recent Bookings</h2>
                <a href="{{ route('bookings.create') }}"
                   class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">+ New</a>
            </div>

            @if($household->bookings->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-gray-400">No bookings yet.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($household->bookings->sortByDesc('start_time')->take(6) as $booking)
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition group">
                            <div class="shrink-0 text-center w-9">
                                <p class="text-xs text-gray-400">{{ $booking->start_time->format('M') }}</p>
                                <p class="text-base font-bold text-gray-900 leading-tight">{{ $booking->start_time->format('d') }}</p>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate group-hover:text-blue-600 transition">
                                    {{ $booking->car->brand }} {{ $booking->car->model }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $booking->start_time->format('H:i') }} → {{ $booking->end_time->format('H:i') }}
                                    &bull; {{ $booking->user->fullName }}
                                </p>
                            </div>
                            <span class="shrink-0 w-2 h-2 rounded-full
                                {{ $booking->status === 'approved' ? 'bg-green-400' : ($booking->status === 'rejected' ? 'bg-red-400' : 'bg-yellow-400') }}">
                            </span>
                        </a>
                    @endforeach
                </div>
                @if($household->bookings->count() > 6)
                    <div class="px-5 py-3 border-t border-gray-100 text-center">
                        <a href="{{ route('bookings.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all {{ $household->bookings->count() }} bookings
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
