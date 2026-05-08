@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('approval-rules.show', $rule) }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Edit Rule</h1>
    </div>

    <form action="{{ route('approval-rules.update', $rule) }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Household</label>
            <select name="household_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($households as $household)
                    <option value="{{ $household->id }}" {{ old('household_id', $rule->household_id) == $household->id ? 'selected' : '' }}>
                        {{ $household->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
            <select name="user_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $rule->user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->fullName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rule Type</label>
            <select name="rule_type" required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="max_days_ahead" {{ old('rule_type', $rule->rule_type) === 'max_days_ahead' ? 'selected' : '' }}>Max days ahead</option>
                <option value="fixed_slots" {{ old('rule_type', $rule->rule_type) === 'fixed_slots' ? 'selected' : '' }}>Fixed slots</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Value</label>
            <input type="text" name="value" value="{{ old('value', $rule->value) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
        </div>

        <div class="flex justify-between pt-2">
            <button type="button" onclick="document.getElementById('delete-form').submit()"
                class="px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition">
                Delete
            </button>
            <div class="flex gap-3">
                <a href="{{ route('approval-rules.show', $rule) }}" class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">Save Changes</button>
            </div>
        </div>
    </form>

    <form id="delete-form" action="{{ route('approval-rules.destroy', $rule) }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
@endsection
