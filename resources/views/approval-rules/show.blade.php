@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-2xl">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('approval-rules.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Approval Rule</h1>
        </div>
        <a href="{{ route('approval-rules.edit', $rule) }}" class="px-4 py-2 border border-gray-300 text-sm text-gray-700 rounded-lg hover:bg-gray-50 transition">
            Edit
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <dl class="grid grid-cols-2 gap-6">
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Household</dt>
                <dd class="mt-1">
                    <a href="{{ route('households.show', $rule->household) }}" class="text-blue-600 hover:underline font-medium">
                        {{ $rule->household->name }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">User</dt>
                <dd class="mt-1">
                    <a href="{{ route('users.show', $rule->user) }}" class="text-blue-600 hover:underline font-medium">
                        {{ $rule->user->fullName }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Rule Type</dt>
                <dd class="mt-1">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">{{ $rule->rule_type }}</span>
                </dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Value</dt>
                <dd class="font-mono text-gray-900 mt-1">{{ $rule->value }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500 uppercase tracking-wide">Created</dt>
                <dd class="text-gray-900 mt-1">{{ $rule->created_at->format('d M Y') }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
