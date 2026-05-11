@extends('layouts.app')

@section('wrapperClass', 'h-full flex items-center justify-center')

@section('content')
<div class="text-center max-w-md w-full px-6 py-12">

    {{-- Car blocked by barrier --}}
    <div class="flex justify-center mb-8">
        <svg viewBox="0 0 280 130" class="w-72" fill="none" xmlns="http://www.w3.org/2000/svg">
            {{-- Road --}}
            <rect x="0" y="108" width="200" height="6" rx="3" fill="#E5E7EB"/>
            <rect x="60" y="109" width="20" height="4" rx="2" fill="#D1D5DB"/>
            <rect x="100" y="109" width="20" height="4" rx="2" fill="#D1D5DB"/>

            {{-- Car body --}}
            <rect x="20" y="72" width="145" height="36" rx="8" fill="#3B82F6"/>
            {{-- Car roof --}}
            <path d="M55 72 L75 44 L135 44 L158 72 Z" fill="#2563EB"/>
            {{-- Windows --}}
            <path d="M80 70 L93 50 L128 50 L143 70 Z" fill="#BFDBFE" opacity="0.8"/>
            <line x1="113" y1="50" x2="113" y2="70" stroke="#93C5FD" stroke-width="1.5"/>
            {{-- Headlight --}}
            <rect x="158" y="82" width="8" height="10" rx="2" fill="#FEF08A"/>
            {{-- Tail light --}}
            <rect x="20" y="82" width="7" height="10" rx="2" fill="#FCA5A5"/>
            {{-- Wheels --}}
            <circle cx="55" cy="108" r="16" fill="#1F2937"/>
            <circle cx="55" cy="108" r="8" fill="#6B7280"/>
            <circle cx="55" cy="108" r="3" fill="#9CA3AF"/>
            <circle cx="143" cy="108" r="16" fill="#1F2937"/>
            <circle cx="143" cy="108" r="8" fill="#6B7280"/>
            <circle cx="143" cy="108" r="3" fill="#9CA3AF"/>

            {{-- Barrier pole --}}
            <rect x="200" y="30" width="6" height="84" rx="3" fill="#EF4444"/>
            {{-- Barrier arm --}}
            <rect x="188" y="28" width="80" height="10" rx="4" fill="#EF4444"/>
            {{-- Stripes on barrier --}}
            <rect x="196" y="28" width="10" height="10" rx="2" fill="#FCA5A5" opacity="0.5"/>
            <rect x="216" y="28" width="10" height="10" rx="2" fill="#FCA5A5" opacity="0.5"/>
            <rect x="236" y="28" width="10" height="10" rx="2" fill="#FCA5A5" opacity="0.5"/>
            <rect x="256" y="28" width="10" height="10" rx="2" fill="#FCA5A5" opacity="0.5"/>
            {{-- Lock icon on barrier --}}
            <rect x="207" y="50" width="22" height="18" rx="3" fill="#DC2626"/>
            <path d="M212 50 V45 a6 6 0 0 1 12 0 V50" stroke="#DC2626" stroke-width="3" fill="none" stroke-linecap="round"/>
            <circle cx="218" cy="59" r="3" fill="#FEE2E2"/>

            {{-- Road on right of barrier --}}
            <rect x="200" y="108" width="80" height="6" rx="3" fill="#E5E7EB"/>
        </svg>
    </div>

    <p class="text-xs font-semibold text-red-500 uppercase tracking-widest mb-2">403 — Forbidden</p>
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Road blocked</h1>
    <p class="text-sm text-gray-400 mb-8 leading-relaxed">
        You don't have access to this area.<br>Contact your household admin if this seems wrong.
    </p>

    <div class="flex items-center justify-center gap-3">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Go back
        </a>
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
    </div>
</div>
@endsection
