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
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <p class="text-gray-500 mb-4">No approval rules yet.</p>
            <a href="{{ route('approval-rules.create') }}" class="text-blue-600 hover:underline text-sm">Add one now</a>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Household</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rule Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($rules as $rule)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $rule->household->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $rule->user->fullName }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">{{ $rule->rule_type }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 font-mono">{{ $rule->value }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('approval-rules.show', $rule) }}" class="text-blue-600 hover:underline text-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
