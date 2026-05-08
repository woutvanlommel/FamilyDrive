@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Cars</h1>
        <a href="{{ route('cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + Add Car
        </a>
    </div>

    @if($cars->isEmpty())
        <div class="bg-white rounded-xl border border-dashed border-gray-300 p-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1M13 16H9m4 0H9m-5 0H3m16-10h1a1 1 0 011 1v4a1 1 0 01-1 1h-1m0 0l-1.5 4M3 7l1.5 9" />
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-700 mb-1">No cars yet</h3>
            <p class="text-sm text-gray-400 mb-5">Add a car to your household to start making bookings.</p>
            <a href="{{ route('cars.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
                Add first car
            </a>
        </div>
    @else
        {{-- Group by household --}}
        @foreach($cars->groupBy(fn($car) => $car->household->name) as $householdName => $householdCars)
            <div>
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">{{ $householdName }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($householdCars as $car)
                        <a href="{{ route('cars.show', $car) }}"
                           class="group bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-green-200 transition-all duration-200 flex flex-col gap-4">

                            <div class="flex items-start justify-between">
                                <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1.5 1M13 16l1.5-1M13 16H9m4 0H9m-5 0H3m16-10h1a1 1 0 011 1v4a1 1 0 01-1 1h-1m0 0l-1.5 4M3 7l1.5 9" />
                                    </svg>
                                </div>
                                <span class="text-xs font-mono font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full tracking-wide">
                                    {{ $car->license_plate }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-900 group-hover:text-green-700 transition text-base">
                                    {{ $car->brand }} {{ $car->model }}
                                </h3>
                                <p class="text-sm text-gray-400 mt-0.5">{{ $car->seats }} seats</p>
                            </div>

                            <div class="flex items-center gap-5 pt-4 border-t border-gray-100 text-sm text-gray-500">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $car->bookings->count() }} bookings
                                </span>
                                <span class="ml-auto text-gray-300 group-hover:text-green-400 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
