<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Beschikbaarheid Bewerken') }}
        </h2>
    </x-slot>

    <main class="py-10 bg-[#E6F0FA] min-h-screen">
        <!-- Titelbalk -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-xl shadow text-white text-center md:text-left">
                <h3 class="text-2xl font-bold">Beschikbaarheid Bewerken</h3>
            </div>
        </section>

        <!-- Flash berichten / errors -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-6">
            @if ($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-2xl shadow mb-4 border-l-4 border-red-500">
                <strong>Er zijn fouten gevonden:</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </section>

        <!-- Formulier -->
        <section class="w-11/12 md:w-3/4 mx-auto bg-white shadow-xl rounded-2xl p-6">
            <form action="{{ route('availabilities.update', $availability->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Verborgen user_id veld --}}
                <input type="hidden" name="user_id" value="{{ $availability->user_id }}">

                <div class="mb-4">
                    <label for="instructor_name" class="block font-semibold text-gray-700 mb-1">Naam instructeur</label>
                    <input type="text" name="instructor_name" id="instructor_name" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('instructor_name', $availability->instructor_name) }}" required>
                </div>

                <div class="mb-4">
                    <label for="status" class="block font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Kies status --</option>
                        <option value="beschikbaar" {{ (old('status', $availability->status) == 'beschikbaar') ? 'selected' : '' }}>Beschikbaar</option>
                        <option value="niet beschikbaar" {{ (old('status', $availability->status) == 'niet beschikbaar') ? 'selected' : '' }}>Niet beschikbaar</option>
                    </select>
                </div>

                <div class="flex gap-4 mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-2xl shadow transition">
                        Bijwerken
                    </button>
                    <a href="{{ route('availabilities.index') }}" class="bg-gray-200 hover:bg-gray-300 text-black font-semibold px-6 py-2 rounded-2xl shadow transition">
                        Annuleren
                    </a>
                </div>
            </form>
        </section>
    </main>
</x-app-layout>
