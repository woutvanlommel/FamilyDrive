@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('approval-rules.index') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Add Approval Rule</h1>
    </div>

    <form action="{{ route('approval-rules.store') }}" method="POST" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @csrf

        {{-- Scope --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">1 — Scope</p>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Household <span class="text-red-400">*</span></label>
                    <select name="household_id" required
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('household_id') border-red-400 @enderror">
                        <option value="">Select household</option>
                        @foreach($households as $household)
                            <option value="{{ $household->id }}" {{ old('household_id') == $household->id ? 'selected' : '' }}>
                                {{ $household->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('household_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Applies to <span class="text-red-400">*</span></label>
                    <select name="user_id" required
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('user_id') border-red-400 @enderror">
                        <option value="">Select user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->fullName }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Rule --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">2 — Rule</p>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Type <span class="text-red-400">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-3 px-4 py-3 rounded-lg border-2 cursor-pointer transition
                            has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50 border-gray-200 hover:border-gray-300 hover:bg-gray-50">
                            <input type="radio" name="rule_type" value="max_days_ahead"
                                {{ old('rule_type') === 'max_days_ahead' ? 'checked' : '' }} class="sr-only" required>
                            <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center shrink-0 text-purple-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Max days ahead</p>
                                <p class="text-xs text-gray-400">Booking window limit</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 px-4 py-3 rounded-lg border-2 cursor-pointer transition
                            has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50 border-gray-200 hover:border-gray-300 hover:bg-gray-50">
                            <input type="radio" name="rule_type" value="fixed_slots"
                                {{ old('rule_type') === 'fixed_slots' ? 'checked' : '' }} class="sr-only">
                            <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center shrink-0 text-orange-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Fixed slots</p>
                                <p class="text-xs text-gray-400">Time-based restrictions</p>
                            </div>
                        </label>
                    </div>
                    @error('rule_type') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Value <span class="text-red-400">*</span></label>
                    <input type="text" name="value" value="{{ old('value') }}"
                        placeholder='e.g. {"days": 30}'
                        class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('value') border-red-400 @enderror">
                    <p class="text-xs text-gray-400 mt-1.5">Enter as JSON — e.g. <code class="font-mono bg-gray-100 px-1 rounded">{"days": 30}</code> or <code class="font-mono bg-gray-100 px-1 rounded">{"slots": ["08:00-12:00"]}</code></p>
                    @error('value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
            <a href="{{ route('approval-rules.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-200 rounded-lg transition">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                Create Rule
            </button>
        </div>
    </form>
</div>
@endsection
