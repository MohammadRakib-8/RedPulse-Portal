<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(auth()->user()->role === 'donor')
                        <h3 class="text-lg font-semibold mb-4">Welcome, Donor!</h3>
                        <p class="mb-4">Manage your blood donation profile and view donation opportunities.</p>
                        <a href="{{ route('donor.profile') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            View Profile
                        </a>
                    @elseif(auth()->user()->role === 'hospital')
                        <h3 class="text-lg font-semibold mb-4">Welcome, Hospital!</h3>
                        <p class="mb-4">Create blood requests and manage your blood inventory.</p>
                        <a href="{{ route('blood.request.create') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                            Create Blood Request
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <h3 class="text-lg font-semibold mb-4">Welcome, Admin!</h3>
                        <p class="mb-4">Manage the blood donation system.</p>
                        <a href="{{ route('admin.requests') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                            Manage Requests
                        </a>
                    @else
                        <p>{{ __("You're logged in!") }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
