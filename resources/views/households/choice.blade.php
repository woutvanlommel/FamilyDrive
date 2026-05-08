@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8 text-center">Get Started</h1>
    
    <p class="text-gray-600 text-center mb-12">
        You don't belong to any household yet. Would you like to create a new one or join an existing household?
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Create Household -->
        <div class="bg-white rounded-lg shadow-md p-8 border-2 border-transparent hover:border-blue-600 transition">
            <div class="text-4xl mb-4">🏠</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Create New Household</h2>
            <p class="text-gray-600 mb-6">
                Start a new household and invite family members to share your cars.
            </p>
            <a href="{{ route('households.create') }}" class="inline-block w-full text-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition">
                Create Household
            </a>
        </div>

        <!-- Join Household -->
        <div class="bg-white rounded-lg shadow-md p-8 border-2 border-transparent hover:border-green-600 transition">
            <div class="text-4xl mb-4">👥</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Join Household</h2>
            <p class="text-gray-600 mb-6">
                You have been invited to a household? Enter the invite code to join.
            </p>
            <button onclick="openJoinModal()" class="inline-block w-full text-center bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-medium transition">
                Join Household
            </button>
        </div>
    </div>
</div>

<!-- Join Modal (basic for now, we'll improve this) -->
<div id="joinModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold mb-4">Join Household</h2>
        <p class="text-gray-600 mb-6">Enter the invite code provided by your household admin.</p>
        <form>
            <input type="text" placeholder="Invite Code" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 font-medium transition">
                Join
            </button>
        </form>
        <button onclick="closeJoinModal()" class="w-full mt-2 text-gray-600 py-2 rounded-lg hover:bg-gray-100">
            Cancel
        </button>
    </div>
</div>

<script>
    function openJoinModal() {
        document.getElementById('joinModal').classList.remove('hidden');
    }
    function closeJoinModal() {
        document.getElementById('joinModal').classList.add('hidden');
    }
</script>
@endsection