<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('🏄‍♂️ Subscription Bewerken') }}
        </h2>
    </x-slot>

    <main class="py-10 bg-gradient-to-b from-blue-100 via-blue-50 to-white dark:from-gray-900 dark:via-gray-800 min-h-screen">
        <section class="w-11/12 md:w-3/4 lg:w-1/2 mx-auto">
            <div class="bg-white shadow-xl rounded-2xl p-8">
                <h1 class="text-2xl font-bold text-blue-700 mb-6">Subscription Bewerken</h1>

                <!-- Validation Errors -->
                @if ($errors->any())
                <div class="bg-red-100 text-red-800 px-4 py-3 rounded-2xl shadow mb-6 border-l-4 border-red-500">
                    <strong>Er zijn fouten gevonden:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('subscriptions.update', $subscription->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Hidden package_id -->
                    <input type="hidden" name="package_id" value="{{ old('package_id', $subscription->package_id) }}">

                    <div>
                        <label for="name" class="block font-semibold mb-1">Naam</label>
                        <input type="text" name="name" id="name" class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('name', $subscription->name) }}" required>
                    </div>

                    <div>
                        <label for="email" class="block font-semibold mb-1">E-mail</label>
                        <input type="email" name="email" id="email" class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('email', $subscription->email) }}" required>
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold mb-1">Telefoon</label>
                        <input type="text" name="phone" id="phone" class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Optioneel" value="{{ old('phone', $subscription->phone) }}">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Gekozen Pakket</label>
                        <input type="text" class="w-full border border-gray-200 rounded-2xl px-4 py-2 bg-blue-50 text-gray-700" value="{{ $subscription->pakket_naam ?? 'Onbekend' }}" readonly>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Aantal Lessen</label>
                        <input type="text" class="w-full border border-gray-200 rounded-2xl px-4 py-2 bg-blue-50 text-gray-700" value="{{ $subscription->aantal_lessons ?? '-' }}" readonly>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Prijs (€)</label>
                        <input type="text" class="w-full border border-gray-200 rounded-2xl px-4 py-2 bg-blue-50 text-gray-700" value="{{ number_format($subscription->pakket_prijs ?? 0, 2, ',', '.') }}" readonly>
                    </div>

                    <div class="flex justify-end gap-3 mt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-2xl shadow transition">
                            Bijwerken
                        </button>
                        <a href="{{ route('subscriptions.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-2xl shadow transition">
                            Annuleren
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</x-app-layout>
