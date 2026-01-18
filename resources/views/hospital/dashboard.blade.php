<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Hospital Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Requests Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Total Blood Requests</p>
                                <p class="text-3xl font-semibold">{{ $totalRequests }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Pending Requests</p>
                                <p class="text-3xl font-semibold text-yellow-600">{{ $pendingRequests }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed Requests Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Completed Requests</p>
                                <p class="text-3xl font-semibold text-green-600">{{ $completedRequests }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex gap-4 flex-wrap">
                        <a href="{{ route('blood.request.create') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded transition">
                            Create New Blood Request
                        </a>
                        <a href="{{ route('hospital.my.requests') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                            View All Requests & Responses
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Requests with Responses -->
            @if($requests->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Recent Blood Requests</h3>
                        <div class="space-y-4">
                            @foreach($requests->take(5) as $request)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3">
                                                <span class="text-2xl font-bold text-red-600">{{ $request->blood_group }}</span>
                                                <div>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400">Units Needed: <span class="font-semibold text-gray-900 dark:text-white">{{ $request->units }}</span></p>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400">Location: <span class="font-semibold text-gray-900 dark:text-white">{{ $request->city }}</span></p>
                                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            @if($request->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    ⏳ Pending
                                </span>
                            @elseif($request->status === 'confirmed')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    ✓ Confirmed
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                    ✓ Completed
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Admin Response Display -->
                    @if($request->response)
                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded p-3 mb-2">
                                <p class="text-sm font-semibold text-blue-900 dark:text-blue-200 mb-2">Admin Response:</p>
                                <div class="flex items-center gap-4 flex-wrap">
                                    <div>
                                        @if($request->response->response === 'approved')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                ✓ Approved
                                            </span>
                                        @elseif($request->response->response === 'rejected')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                ✗ Rejected
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                ⏳ Pending Review
                                            </span>
                                        @endif
                                    </div>
                                    @if($request->response->available_units)
                                        <div>
                                            <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Available Units:</strong> {{ $request->response->available_units }}</p>
                                        </div>
                                    @endif
                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                        Response on: {{ $request->response->response_date->format('M d, Y') }}
                                    </div>
                                </div>
                                @if($request->response->admin_notes)
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Notes:</strong> {{ $request->response->admin_notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm text-yellow-700 dark:text-yellow-300">
                                <span class="inline-block w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                Waiting for admin response...
                            </p>
                        </div>
                    @endif

                    <div class="mt-3 text-xs text-gray-500 dark:text-gray-500">
                        Requested on: {{ $request->created_at->format('M d, Y - H:i') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
            <p class="text-gray-500 dark:text-gray-400 mb-4">No blood requests created yet.</p>
            <a href="{{ route('blood.request.create') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded transition">
                Create Your First Request
            </a>
        </div>
    </div>
@endif
        </div>
    </div>
        </div>
    </div>
</x-app-layout>