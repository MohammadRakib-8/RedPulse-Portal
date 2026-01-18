<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Blood Requests Card -->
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

                <!-- Total Donors Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Total Donors</p>
                                <p class="text-3xl font-semibold text-blue-600">{{ $totalDonors }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hospitals Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Total Hospitals</p>
                                <p class="text-3xl font-semibold text-green-600">{{ \App\Models\Hospital::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Admin Actions</h3>
                    <div class="flex gap-4 flex-wrap">
                        <a href="{{ route('admin.requests') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded transition">
                            Manage Blood Requests
                        </a>
                        <a href="{{ route('admin.donors') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                            View All Donors
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Blood Requests with Hospital Responses -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Recent Blood Requests & Responses</h3>
                    <div class="space-y-4">
                        @forelse($recentRequests as $request)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3">
                                            <span class="text-xl font-bold text-red-600">{{ $request->blood_group }}</span>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $request->hospital->hospital_name }}</p>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">{{ $request->hospital->user->name }} • {{ $request->city }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $request->units }} Units</p>
                                        @if($request->status === 'pending')
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 mt-1">
                                                ⏳ Pending
                                            </span>
                                        @elseif($request->status === 'confirmed')
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 mt-1">
                                                ✓ Confirmed
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 mt-1">
                                                Completed
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($request->response)
                                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 bg-blue-50 dark:bg-blue-900/20 p-3 rounded">
                                        <p class="text-xs font-semibold text-blue-900 dark:text-blue-200 mb-2">Your Response:</p>
                                        <div class="flex items-center gap-3 flex-wrap">
                                            @if($request->response->response === 'approved')
                                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    ✓ Approved
                                                </span>
                                            @elseif($request->response->response === 'rejected')
                                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                    ✗ Rejected
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                    ⏳ Pending
                                                </span>
                                            @endif
                                            @if($request->response->available_units)
                                                <span class="text-xs text-gray-700 dark:text-gray-300"><strong>Units:</strong> {{ $request->response->available_units }}</span>
                                            @endif
                                            <span class="text-xs text-gray-600 dark:text-gray-400">{{ $request->response->response_date->format('M d, Y') }}</span>
                                        </div>
                                        @if($request->response->admin_notes)
                                            <p class="text-xs text-gray-700 dark:text-gray-300 mt-2"><strong>Notes:</strong> {{ $request->response->admin_notes }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                                        <p class="text-xs text-yellow-700 dark:text-yellow-300">⏳ Waiting for your response</p>
                                        <a href="{{ route('admin.request.detail', $request->id) }}" class="inline-block text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 mt-2">Respond now →</a>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">No blood requests yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Registered Donors -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Recently Registered Donors</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-gray-200 dark:border-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Email</th>
                                    <th class="px-4 py-2 text-left font-semibold">Blood Group</th>
                                    <th class="px-4 py-2 text-left font-semibold">City</th>
                                    <th class="px-4 py-2 text-left font-semibold">Phone</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-left font-semibold">Registered</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recentDonors as $donor)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-4 py-3 font-medium">{{ $donor->user->name }}</td>
                                        <td class="px-4 py-3">{{ $donor->user->email }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                {{ $donor->blood_group }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">{{ $donor->city }}</td>
                                        <td class="px-4 py-3">{{ $donor->phone }}</td>
                                        <td class="px-4 py-3">
                                            @if($donor->verified)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    ✓ Verified
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                    Not Verified
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $donor->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                            No donors registered yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.donors') }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">
                            View all donors →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>