@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Households</h1>
        <a href="{{ route('households.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + New Household
        </a>
    </div>

    @if($households->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <p class="text-gray-500 mb-4">You don't belong to any household yet.</p>
            <a href="{{ route('households.create') }}" class="text-blue-600 hover:underline text-sm">Create one now</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($households as $household)
                <a href="{{ route('households.show', $household) }}" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md transition group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                            {{ $household->pivot->role }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition">{{ $household->name }}</h3>
                    @if($household->city)
                        <p class="text-sm text-gray-500 mt-1">{{ $household->city }}, {{ $household->country }}</p>
                    @endif
                    <div class="flex gap-4 mt-4 text-sm text-gray-500">
                        <span>{{ $household->users->count() }} members</span>
                        <span>{{ $household->cars->count() }} cars</span>
                        <span>{{ $household->bookings->count() }} bookings</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
