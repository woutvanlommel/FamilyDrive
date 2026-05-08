@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-xl">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('approval-rules.index') }}" class="text-gray-400 hover:text-gray-600 transition mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Approval Rule</h1>
        </div>
        <a href="{{ route('approval-rules.edit', $rule) }}"
           class="px-4 py-2 border border-gray-200 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 transition">
            Edit
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        {{-- Rule type header --}}
        <div class="px-5 py-5 border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center
                {{ $rule->rule_type === 'max_days_ahead' ? 'bg-purple-50 text-purple-600' : 'bg-orange-50 text-orange-600' }}">
                @if($rule->rule_type === 'max_days_ahead')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @endif
            </div>
            <div>
                <p class="font-semibold text-gray-900">{{ str_replace('_', ' ', ucfirst($rule->rule_type)) }}</p>
                <p class="text-sm text-gray-400">
                    @if($rule->rule_type === 'max_days_ahead')
                        Limits how far in advance a booking can be made
                    @else
                        Restricts to fixed time slots
                    @endif
                </p>
            </div>
        </div>

        {{-- Details --}}
        <div class="divide-y divide-gray-50">
            <div class="flex items-center justify-between px-5 py-3.5">
                <span class="text-sm text-gray-500">Household</span>
                <a href="{{ route('households.show', $rule->household) }}" class="text-sm font-medium text-blue-600 hover:underline">
                    {{ $rule->household->name }}
                </a>
            </div>
            <div class="flex items-center justify-between px-5 py-3.5">
                <span class="text-sm text-gray-500">Applies to</span>
                <a href="{{ route('users.show', $rule->user) }}" class="text-sm font-medium text-blue-600 hover:underline">
                    {{ $rule->user->fullName }}
                </a>
            </div>
            <div class="px-5 py-3.5">
                <span class="text-sm text-gray-500 block mb-2">Value</span>
                <pre class="text-sm font-mono text-gray-900 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 overflow-x-auto">{{ json_encode($rule->value, JSON_PRETTY_PRINT) }}</pre>
            </div>
            <div class="flex items-center justify-between px-5 py-3.5">
                <span class="text-sm text-gray-500">Created</span>
                <span class="text-sm text-gray-700">{{ $rule->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
