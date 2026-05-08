@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('cars.index') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Add Car</h1>
    </div>

    <form action="{{ route('cars.store') }}" method="POST" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @csrf

        {{-- Household --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">1 — Household</p>
            <div class="grid grid-cols-1 sm:grid-cols-{{ $households->count() > 3 ? '2' : $households->count() }} gap-2">
                @foreach($households as $household)
                    <label class="flex items-center gap-3 px-4 py-3 rounded-lg border-2 cursor-pointer transition
                        has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-gray-300 hover:bg-gray-50">
                        <input type="radio" name="household_id" value="{{ $household->id }}"
                            {{ old('household_id') == $household->id ? 'checked' : '' }} class="sr-only" required>
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-gray-100 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ $household->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('household_id') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
        </div>

        {{-- Vehicle details --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">2 — Vehicle Details</p>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Brand <span class="text-red-400">*</span></label>
                        <input type="text" name="brand" value="{{ old('brand') }}" required
                            placeholder="e.g. Volkswagen"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('brand') border-red-400 @enderror">
                        @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Model <span class="text-red-400">*</span></label>
                        <input type="text" name="model" value="{{ old('model') }}" required
                            placeholder="e.g. Golf"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('model') border-red-400 @enderror">
                        @error('model') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">License Plate <span class="text-red-400">*</span></label>
                        <input type="text" name="license_plate" value="{{ old('license_plate') }}" required
                            placeholder="e.g. 1-ABC-234"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('license_plate') border-red-400 @enderror">
                        @error('license_plate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Seats <span class="text-red-400">*</span></label>
                        <input type="number" name="seats" value="{{ old('seats', 5) }}" min="1" max="9" required
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('seats') border-red-400 @enderror">
                        @error('seats') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
            <a href="{{ route('cars.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-200 rounded-lg transition">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                Add Car
            </button>
        </div>
    </form>
</div>
@endsection
