<x-app-layout>
    <div class="flex flex-col min-h-screen bg-gradient-to-b from-blue-50 to-blue-100">
        <main class="flex-grow container mt-14 px-4 max-w-3xl mx-auto">
            <h1 class="text-4xl font-extrabold mb-10 text-center text-blue-800 tracking-wide">
                Neem contact met ons op
            </h1>

            <!-- Success message -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
            @endif

            <!-- Errors -->
            @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-6">
                <strong>Er zijn fouten gevonden:</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Form -->
            <form action="{{ route('contacts.store') }}" method="POST" class="bg-white rounded-3xl shadow-lg p-8 space-y-6 border-2 border-transparent hover:border-blue-700 transition-all duration-300">
                @csrf

                <div>
                    <label for="naam" class="block text-sm font-medium text-blue-800 mb-1">Naam</label>
                    <input type="text" name="naam" id="naam" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none" value="{{ old('naam') }}" required>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-blue-800 mb-1">E-mailadres</label>
                    <input type="email" name="email" id="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label for="telefoon" class="block text-sm font-medium text-blue-800 mb-1">Telefoonnummer (optioneel)</label>
                    <input type="tel" name="telefoon" id="telefoon" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none" value="{{ old('telefoon') }}">
                </div>

                <div>
                    <label for="bericht" class="block text-sm font-medium text-blue-800 mb-1">Bericht</label>
                    <textarea name="bericht" id="bericht" rows="5" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none" required>{{ old('bericht') }}</textarea>
                </div>

                <div class="flex justify-between">
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold px-6 py-3 rounded-xl hover:from-blue-600 hover:to-teal-500 focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                        Verstuur bericht
                    </button>
                    <a href="{{ url('/') }}" class="bg-gray-300 text-gray-800 font-semibold px-6 py-3 rounded-xl hover:bg-gray-400 transition">
                        Annuleren
                    </a>
                </div>
            </form>
        </main>
    </div>
</x-app-layout>
