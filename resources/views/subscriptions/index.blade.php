<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('🏄‍♂️ Inschrijvingen') }}
        </h2>
    </x-slot>

    <main class="py-10 bg-gradient-to-b from-blue-100 via-blue-50 to-white dark:from-gray-900 dark:via-gray-800 min-h-screen">
        <!-- Titelbalk -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-2xl shadow-xl text-white text-center md:text-left">
                <h3 class="text-2xl font-bold">Gekozen pakketten</h3>
            </div>
        </section>

        <!-- Flash berichten -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-6">
            @if(session('success'))
            <div class="bg-blue-100 text-blue-800 px-4 py-3 rounded-2xl shadow mb-4 border-l-4 border-blue-500">
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-2xl shadow mb-4 border-l-4 border-red-500">
                {{ session('error') }}
            </div>
            @endif
        </section>

        <!-- Subscriptions Cards -->
        <section class="w-11/12 md:w-3/4 mx-auto grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(empty($subscriptions) || count($subscriptions) === 0)
            <div class="text-center text-red-600 px-6 py-4 bg-white shadow rounded-2xl col-span-full">
                Er zijn nog geen inschrijvingen.
            </div>
            @else
            @foreach ($subscriptions as $subscription)
            <div class="bg-white shadow-xl rounded-2xl p-6 hover:scale-105 transition transform">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-bold text-lg text-blue-700">{{ $subscription->pakket_naam ?? 'Onbekend pakket' }}</h4>
                    <span class="text-sm text-gray-500">€{{ $subscription->pakket_prijs !== null ? number_format($subscription->pakket_prijs, 2, ',', '.') : '-' }}</span>
                </div>
                <p class="text-gray-700"><strong>Student:</strong> {{ $subscription->Naam }}</p>
                <p class="text-gray-700"><strong>E-mail:</strong> {{ $subscription->Email }}</p>
                <p class="text-gray-700"><strong>Telefoon:</strong> {{ $subscription->Telefoon ?? '-' }}</p>
                <p class="mt-2 font-semibold text-blue-600">Aantal lessen: {{ $subscription->aantal_lessons ?? '-' }}</p>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="{{ route('subscriptions.edit', $subscription->subscription_id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-2xl shadow text-sm transition">
                        Bewerken
                    </a>
                    <button type="button" onclick="openModal({{ $subscription->subscription_id }})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-2xl shadow text-sm transition">
                        Verwijderen
                    </button>
                </div>
            </div>
            @endforeach
            @endif
        </section>

        <!-- Modal voor verwijderen -->
        <div id="confirmDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white p-6 rounded-2xl shadow-xl w-[90%] max-w-sm text-center">
                <p class="text-lg font-semibold text-gray-800 mb-6">
                    Weet u zeker dat u dit wilt verwijderen?
                </p>

                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-4">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-2xl shadow transition">
                            Verwijderen
                        </button>
                        <button type="button" onclick="closeModal()" class="bg-gray-200 hover:bg-gray-300 text-black px-4 py-2 rounded-2xl shadow transition">
                            Annuleren
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openModal(subscriptionId) {
            const modal = document.getElementById('confirmDeleteModal');
            const form = document.getElementById('deleteForm');
            form.action = `/subscriptions/${subscriptionId}`;
            modal.classList.remove('hidden');
        }

        function closeModal() {
            const modal = document.getElementById('confirmDeleteModal');
            modal.classList.add('hidden');
        }
    </script>
</x-app-layout>
