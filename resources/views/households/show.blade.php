@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('households.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $household->name }}</h1>
                @if($household->city)
                    <p class="text-sm text-gray-500">{{ $household->street }}, {{ $household->city }} {{ $household->postal_code }}, {{ $household->country }}</p>
                @endif
            </div>
        </div>
        <a href="{{ route('households.edit', $household) }}" class="px-4 py-2 border border-gray-300 text-sm text-gray-700 rounded-lg hover:bg-gray-50 transition">
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Members --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Members</h2>
                <span class="text-sm text-gray-500">{{ $household->users->count() }}</span>
            </div>
            <div class="space-y-3">
                @foreach($household->users as $member)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-xs font-bold">
                                {{ substr($member->name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $member->fullName }}</p>
                                <p class="text-xs text-gray-500">{{ $member->email }}</p>
                            </div>
                        </div>
                        <span class="text-xs {{ $member->pivot->role === 'admin' ? 'text-blue-600 bg-blue-50' : 'text-gray-500 bg-gray-100' }} px-2 py-0.5 rounded-full">
                            {{ $member->pivot->role }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Add member --}}
            <div class="mt-4 pt-4 border-t border-gray-100">
                <form action="{{ route('users.add-to-household') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="household_id" value="{{ $household->id }}">
                    <input type="email" name="email" placeholder="Email address"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button type="submit" class="w-full py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-800 transition">
                        Add Member
                    </button>
                </form>
            </div>
        </div>

        {{-- Cars --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Cars</h2>
                <a href="{{ route('cars.create') }}" class="text-xs text-blue-600 hover:underline">+ Add</a>
            </div>
            @if($household->cars->isEmpty())
                <p class="text-sm text-gray-500">No cars yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($household->cars as $car)
                        <a href="{{ route('cars.show', $car) }}" class="flex items-center gap-3 hover:bg-gray-50 rounded-lg p-2 -mx-2 transition">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1M13 16H9" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $car->brand }} {{ $car->model }}</p>
                                <p class="text-xs text-gray-500">{{ $car->license_plate }} &bull; {{ $car->seats }} seats</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent bookings --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-900">Recent Bookings</h2>
                <a href="{{ route('bookings.create') }}" class="text-xs text-blue-600 hover:underline">+ Add</a>
            </div>
            @if($household->bookings->isEmpty())
                <p class="text-sm text-gray-500">No bookings yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($household->bookings->sortByDesc('start_time')->take(5) as $booking)
                        <a href="{{ route('bookings.show', $booking) }}" class="block hover:bg-gray-50 rounded-lg p-2 -mx-2 transition">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900">{{ $booking->car->brand }} {{ $booking->car->model }}</p>
                                <span class="text-xs {{ $booking->status === 'approved' ? 'text-green-600 bg-green-50' : ($booking->status === 'rejected' ? 'text-red-600 bg-red-50' : 'text-yellow-600 bg-yellow-50') }} px-2 py-0.5 rounded-full">
                                    {{ $booking->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $booking->start_time->format('d M, H:i') }} &rarr; {{ $booking->end_time->format('H:i') }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $booking->user->fullName }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
