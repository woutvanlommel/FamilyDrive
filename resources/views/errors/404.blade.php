@extends('layouts.app')

@section('wrapperClass', 'h-full flex items-center justify-center')

@section('content')
<div class="text-center max-w-md w-full px-6 py-12">

    {{-- Lost car with question mark --}}
    <div class="flex justify-center mb-8">
        <svg viewBox="0 0 280 130" class="w-72" fill="none" xmlns="http://www.w3.org/2000/svg">
            {{-- Road fading out --}}
            <rect x="0" y="108" width="180" height="6" rx="3" fill="#E5E7EB"/>
            <rect x="40" y="109" width="20" height="4" rx="2" fill="#D1D5DB"/>
            <rect x="80" y="109" width="20" height="4" rx="2" fill="#D1D5DB"/>
            <rect x="120" y="109" width="20" height="4" rx="2" fill="#D1D5DB"/>
            {{-- Road fading --}}
            <rect x="180" y="108" width="60" height="6" rx="3" fill="#F3F4F6"/>
            <rect x="240" y="108" width="40" height="6" rx="3" fill="#F9FAFB"/>

            {{-- Car body --}}
            <rect x="20" y="72" width="145" height="36" rx="8" fill="#6B7280"/>
            {{-- Car roof --}}
            <path d="M55 72 L75 44 L135 44 L158 72 Z" fill="#4B5563"/>
            {{-- Windows --}}
            <path d="M80 70 L93 50 L128 50 L143 70 Z" fill="#D1D5DB" opacity="0.7"/>
            <line x1="113" y1="50" x2="113" y2="70" stroke="#9CA3AF" stroke-width="1.5"/>
            {{-- Headlight off --}}
            <rect x="158" y="82" width="8" height="10" rx="2" fill="#D1D5DB"/>
            {{-- Tail light --}}
            <rect x="20" y="82" width="7" height="10" rx="2" fill="#FCA5A5"/>
            {{-- Wheels --}}
            <circle cx="55" cy="108" r="16" fill="#1F2937"/>
            <circle cx="55" cy="108" r="8" fill="#6B7280"/>
            <circle cx="55" cy="108" r="3" fill="#9CA3AF"/>
            <circle cx="143" cy="108" r="16" fill="#1F2937"/>
            <circle cx="143" cy="108" r="8" fill="#6B7280"/>
            <circle cx="143" cy="108" r="3" fill="#9CA3AF"/>

            {{-- Question mark bubble --}}
            <circle cx="215" cy="55" r="30" fill="#FEF9C3" stroke="#FDE047" stroke-width="2"/>
            <text x="215" y="66" text-anchor="middle" font-size="32" font-weight="bold" fill="#CA8A04">?</text>

            {{-- Map/sign post --}}
            <rect x="230" y="85" width="4" height="28" rx="2" fill="#9CA3AF"/>
            <rect x="218" y="76" width="28" height="14" rx="3" fill="#9CA3AF"/>
            <text x="232" y="87" text-anchor="middle" font-size="8" fill="white" font-weight="600">???</text>
        </svg>
    </div>

    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">404 — Not Found</p>
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Lost on the road</h1>
    <p class="text-sm text-gray-400 mb-8 leading-relaxed">
        This page doesn't exist or has been moved.<br>Let's get you back on track.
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
