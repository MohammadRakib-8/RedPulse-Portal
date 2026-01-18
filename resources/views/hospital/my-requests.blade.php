<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Blood Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">My Blood Requests</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Track all your blood requests and admin responses</p>
                </div>
                <a href="{{ route('blood.request.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    + New Request
                </a>
            </div>

            <!-- Requests List -->
            @if($requests->isEmpty())
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-8 text-center">
                    <p class="text-gray-500 dark:text-gray-400 mb-4">You haven't created any blood requests yet.</p>
                    <a href="{{ route('blood.request.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        Create First Request
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($requests as $request)
                        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 hover:shadow-md transition">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Blood Group</p>
                                    <p class="text-2xl font-bold text-red-600">{{ $request->blood_group }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Units Needed</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $request->units }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">City</p>
                                    <p class="text-lg text-gray-900 dark:text-white">{{ $request->city }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Request Status</p>
                                    <p class="mt-1">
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
                                    </p>
                                </div>
                            </div>

                            <!-- Admin Response Section -->
                            @if($request->response)
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Admin Response</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Response</p>
                                            <p class="mt-1">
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
                                            </p>
                                        </div>
                                        @if($request->response->available_units)
                                            <div>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">Available Units</p>
                                                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $request->response->available_units }}</p>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Response Date</p>
                                            <p class="text-gray-900 dark:text-white">{{ $request->response->response_date->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    @if($request->response->admin_notes)
                                        <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Notes from Admin:</p>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $request->response->admin_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                    <p class="text-gray-500 dark:text-gray-400">
                                        <span class="inline-block w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                        Waiting for admin response...
                                    </p>
                                </div>
                            @endif

                            <!-- Request Date -->
                            <div class="mt-4 text-xs text-gray-500 dark:text-gray-500">
                                Requested on: {{ $request->created_at->format('M d, Y - H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Back Button -->
            <div class="mt-8">
                <a href="{{ route('hospital.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
