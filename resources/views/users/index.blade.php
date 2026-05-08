@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <h1 class="text-2xl font-bold text-gray-900">Members</h1>

    @if($users->isEmpty())
        <div class="bg-white rounded-xl border border-dashed border-gray-300 p-16 text-center">
            <p class="text-sm text-gray-400">No members found in your households.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($users as $user)
                <a href="{{ route('users.show', $user) }}"
                   class="group bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-blue-200 transition-all duration-200 flex items-center gap-4">

                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-sm font-bold shrink-0 bg-blue-50 text-blue-600 group-hover:bg-blue-100 transition">
                        {{ substr($user->name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 group-hover:text-blue-600 transition truncate">{{ $user->fullName }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                        <div class="flex flex-wrap gap-1 mt-1.5">
                            @foreach($user->households as $household)
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $household->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-400 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
