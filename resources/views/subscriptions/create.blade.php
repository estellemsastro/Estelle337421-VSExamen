<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('🏄‍♂️ Inschrijven voor jouw pakket') }}
        </h2>
    </x-slot>

    <main class="py-10 bg-gradient-to-b from-blue-100 via-blue-50 to-white dark:from-gray-900 dark:via-gray-800 min-h-screen">
        <section class="w-11/12 md:w-3/4 lg:w-1/2 mx-auto">
            <div class="bg-white shadow-xl rounded-2xl p-6 hover:scale-105 transition transform">
                <h3 class="text-2xl font-bold text-blue-700 mb-6">Inschrijven voor jouw pakket</h3>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="bg-blue-100 text-blue-800 px-4 py-3 rounded-2xl shadow mb-6 border-l-4 border-blue-500">
                        {{ session('success') }}
                    </div>
                @endif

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

                <form action="{{ route('subscriptions.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Hidden Package ID -->
                    <input type="hidden" name="package_id" value="{{ request('package_id') }}">

                    <div>
                        <label for="name" class="block font-semibold mb-1">Naam</label>
                        <input type="text" name="name" id="name"
                               class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               value="{{ old('name') }}" required>
                    </div>

                    <div>
                        <label for="email" class="block font-semibold mb-1">E-mailadres</label>
                        <input type="email" name="email" id="email"
                               class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               value="{{ old('email') }}" required>
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold mb-1">Telefoonnummer (optioneel)</label>
                        <input type="tel" name="phone" id="phone"
                               class="w-full border border-gray-300 rounded-2xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               value="{{ old('phone') }}">
                    </div>

                    <div class="flex justify-end gap-3 mt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-2xl shadow transition">
                            Start met lessen
                        </button>
                        <a href="{{ url('/') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-2xl shadow transition">
                            Annuleren
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</x-app-layout>
