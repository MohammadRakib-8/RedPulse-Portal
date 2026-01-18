<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Request Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Request Information -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Request Information</h2>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Blood Group</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $request->blood_group }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Units Needed</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $request->units }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">City</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $request->city }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Status</p>
                                <p class="text-lg font-semibold">
                                    @if($request->status === 'pending')
                                        <span class="text-yellow-600 dark:text-yellow-400">Pending</span>
                                    @elseif($request->status === 'confirmed')
                                        <span class="text-green-600 dark:text-green-400">Confirmed</span>
                                    @else
                                        <span class="text-gray-600 dark:text-gray-400">Completed</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Hospital Information -->
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Hospital Information</h2>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Hospital Name</p>
                                <p class="text-gray-900 dark:text-white">{{ $request->hospital->hospital_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Contact Person</p>
                                <p class="text-gray-900 dark:text-white">{{ $request->hospital->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Email</p>
                                <p class="text-gray-900 dark:text-white">{{ $request->hospital->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Phone</p>
                                <p class="text-gray-900 dark:text-white">{{ $request->hospital->phone }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">City</p>
                                <p class="text-gray-900 dark:text-white">{{ $request->hospital->city }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Current Response -->
                    @if($request->response)
                        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Current Response</h2>
                            
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Response Status</p>
                                    <p class="text-lg font-semibold">
                                        @if($request->response->response === 'approved')
                                            <span class="text-green-600 dark:text-green-400">✓ Approved</span>
                                        @elseif($request->response->response === 'rejected')
                                            <span class="text-red-600 dark:text-red-400">✗ Rejected</span>
                                        @else
                                            <span class="text-yellow-600 dark:text-yellow-400">⏳ Pending</span>
                                        @endif
                                    </p>
                                </div>
                                @if($request->response->available_units)
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Available Units</p>
                                        <p class="text-gray-900 dark:text-white">{{ $request->response->available_units }}</p>
                                    </div>
                                @endif
                                @if($request->response->admin_notes)
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Notes</p>
                                        <p class="text-gray-900 dark:text-white">{{ $request->response->admin_notes }}</p>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Response Date</p>
                                    <p class="text-gray-900 dark:text-white">{{ $request->response->response_date->format('M d, Y - H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Response Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 sticky top-4">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Respond to Request</h2>
                        
                        <form action="{{ route('admin.request.respond', $request->id) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label for="response" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Decision
                                </label>
                                <select name="response" id="response" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select a decision</option>
                                    <option value="approved">✓ Approve</option>
                                    <option value="rejected">✗ Reject</option>
                                    <option value="pending">⏳ Pending Review</option>
                                </select>
                                @error('response')
                                    <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="available_units" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Available Units (if approved)
                                </label>
                                <input type="number" name="available_units" id="available_units" min="1" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0">
                                @error('available_units')
                                    <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="admin_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Notes
                                </label>
                                <textarea name="admin_notes" id="admin_notes" rows="4" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add any notes..."></textarea>
                                @error('admin_notes')
                                    <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                                Submit Response
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="mt-6">
                <a href="{{ route('admin.requests') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                    ← Back to Requests
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
