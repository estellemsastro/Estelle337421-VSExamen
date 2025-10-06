<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('🏄‍♂️ Kite & Surf School Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-blue-100 via-blue-50 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-800 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Packages Bought -->
                <div class="p-6 bg-gradient-to-r from-green-400 to-green-500 text-white rounded-2xl shadow-xl hover:scale-105 transform transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-80">Packages Bought</p>
                            <h3 class="text-4xl font-bold mt-2">{{ $packagesBought }}</h3>
                        </div>
                        <div class="text-4xl opacity-50">🎁</div>
                    </div>
                </div>

                <!-- Lessons Planned -->
                <div class="p-6 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-2xl shadow-xl hover:scale-105 transform transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-80">Lessons Planned</p>
                            <h3 class="text-4xl font-bold mt-2">{{ $lessonsPlanned }}</h3>
                        </div>
                        <div class="text-4xl opacity-50">📅</div>
                    </div>
                </div>

                <!-- Reservations -->
                <div class="p-6 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-2xl shadow-xl hover:scale-105 transform transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium opacity-80">Reservations</p>
                            <h3 class="text-4xl font-bold mt-2">{{ $reservationsCount }}</h3>
                        </div>
                        <div class="text-4xl opacity-50">📋</div>
                    </div>
                </div>
            </div>

            <!-- Recent Reservations Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Latest Reservations</h3>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Most recent first</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-blue-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-200 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-200 uppercase tracking-wider">Package</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-200 uppercase tracking-wider">Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-200 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach(App\Models\Reservation::latest()->take(5)->get() as $reservation)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">{{ $reservation->user_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">{{ $reservation->package_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">{{ $reservation->paid ? 'Yes' : 'No' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">{{ $reservation->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
