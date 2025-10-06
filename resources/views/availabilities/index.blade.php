<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Beschikbaarheid') }}
        </h2>
    </x-slot>

    <main class="py-10 bg-[#E6F0FA] min-h-screen">
        <!-- Titelbalk -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-xl shadow text-white text-center md:text-left">
                <h3 class="text-2xl font-bold">Beschikbaarheden</h3>
            </div>
        </section>

        <!-- Flash berichten -->
        <section class="w-11/12 md:w-3/4 mx-auto mb-6">
            @if(session('success'))
            <div class="bg-blue-100 text-blue-800 px-4 py-3 rounded shadow mb-4 border-l-4 border-blue-500">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded shadow mb-4 border-l-4 border-red-500">
                {{ session('error') }}
            </div>
            @endif
        </section>

        <!-- Toevoegen knop -->
        <div class="w-11/12 md:w-3/4 mx-auto flex justify-end mb-6">
            <a href="{{ route('availabilities.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white text-lg font-semibold px-6 py-2 rounded shadow transition-all">
                + Nieuwe beschikbaarheid
            </a>
        </div>

        <!-- Beschikbaarheid Tabel -->
        <section class="w-11/12 md:w-3/4 mx-auto">
            @if($availabilities->isEmpty())
            <div class="text-center text-red-600 px-6 py-4 bg-white shadow rounded-xl">
                Er zijn nog geen beschikbaarheden.
            </div>
            @else
            <div class="overflow-x-auto bg-white shadow rounded-xl">
                <table class="w-full text-left text-gray-700">
                    <thead class="bg-blue-600 text-white uppercase">
                        <tr>
                            <th class="px-6 py-4 border-r border-gray-300">Instructor Naam</th>
                            <th class="px-6 py-4 border-r border-gray-300">Status</th>
                            <th class="px-6 py-4">Acties</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($availabilities as $availability)
                        <tr class="border-t border-gray-200 hover:bg-blue-50 transition">
                            <td class="px-6 py-4 border-r border-gray-300">{{ $availability->instructor_name ?? '-' }}</td>
                            <td class="px-6 py-4 border-r border-gray-300">{{ ucfirst($availability->status) }}</td>
                            <td class="px-6 py-4 flex gap-2">
                                <a href="{{ route('availabilities.edit', $availability->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded shadow text-sm transition">
                                    Bewerken
                                </a>
                                <button type="button"
                                    onclick="openModal({{ $availability->id }})"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow text-sm transition">
                                    Verwijderen
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </section>

        <!-- Modal voor verwijderen -->
        <div id="confirmDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white p-6 rounded-xl shadow-xl w-[90%] max-w-sm text-center">
                <p class="text-lg font-semibold text-gray-800 mb-6">
                    Weet u zeker dat u dit wilt verwijderen?
                </p>

                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center gap-4">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow transition">
                            Verwijderen
                        </button>
                        <button type="button" onclick="closeModal()" class="bg-gray-200 hover:bg-gray-300 text-black px-4 py-2 rounded shadow transition">
                            Annuleren
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openModal(id) {
            const modal = document.getElementById('confirmDeleteModal');
            const form = document.getElementById('deleteForm');

            form.action = `/availabilities/${id}`;
            modal.classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('confirmDeleteModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
