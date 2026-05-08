@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Bookings</h1>
        <a href="{{ route('bookings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium transition">
            + New Booking
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <p class="text-gray-500 mb-4">No bookings yet.</p>
            <a href="{{ route('bookings.create') }}" class="text-blue-600 hover:underline text-sm">Create one now</a>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Car</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Who</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Household</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings->sortByDesc('start_time') as $booking)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $booking->car->brand }} {{ $booking->car->model }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->user->fullName }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->start_time->format('d M, H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->end_time->format('d M, H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->household->name }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs {{ $booking->status === 'approved' ? 'text-green-600 bg-green-50' : ($booking->status === 'rejected' ? 'text-red-600 bg-red-50' : 'text-yellow-600 bg-yellow-50') }} px-2 py-1 rounded-full">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 hover:underline text-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
