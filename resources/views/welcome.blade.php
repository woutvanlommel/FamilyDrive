@extends('layouts.app')

@section('content')
<div class="text-center py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to FamilyDrive 🚗</h1>
    <p class="text-xl text-gray-600 mb-8">Smart car sharing for families and households</p>
    <p class="text-gray-600 mb-8">Manage your shared vehicles, schedule bookings, and approve requests - all in one place.</p>
    
    @auth
        <a href="{{ route('households.index') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition">
            Get Started
        </a>
    @else
        <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition">
            Sign Up Now
        </a>
    @endauth
</div>
@endsection