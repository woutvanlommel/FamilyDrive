@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Approval Rules</h1>
        <a href="{{ route('approval-rules.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + Add Rule
        </a>
    </div>

    @if($rules->isEmpty())
        <div class="bg-white rounded-xl border border-dashed border-gray-300 p-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-700 mb-1">No approval rules</h3>
            <p class="text-sm text-gray-400 mb-5">Rules define booking constraints per household and user.</p>
            <a href="{{ route('approval-rules.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
                Add first rule
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="divide-y divide-gray-100">
                @foreach($rules as $rule)
                    <a href="{{ route('approval-rules.show', $rule) }}"
                       class="flex items-center gap-5 px-5 py-4 hover:bg-gray-50 transition group">

                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0
                            {{ $rule->rule_type === 'max_days_ahead' ? 'bg-purple-50 text-purple-600' : 'bg-orange-50 text-orange-600' }}">
                            @if($rule->rule_type === 'max_days_ahead')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">
                                {{ $rule->household->name }}
                                <span class="text-gray-400 font-normal mx-1">&bull;</span>
                                {{ $rule->user->fullName }}
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                @if($rule->rule_type === 'max_days_ahead')
                                    Max {{ is_array($rule->value) ? ($rule->value['days'] ?? '?') : '?' }} days in advance
                                @else
                                    {{ is_array($rule->value) ? ($rule->value['slots'] ?? '?') : '?' }} fixed slots
                                @endif
                            </p>
                        </div>

                        <span class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full border
                            {{ $rule->rule_type === 'max_days_ahead' ? 'text-purple-700 bg-purple-50 border-purple-200' : 'text-orange-700 bg-orange-50 border-orange-200' }}">
                            {{ str_replace('_', ' ', $rule->rule_type) }}
                        </span>

                        <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-400 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
