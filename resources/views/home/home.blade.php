<x-app-layout>
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-400 to-blue-600 py-20 px-4 text-center text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Welkom bij Windkracht-12</h1>
        <p class="text-lg md:text-xl mb-6 max-w-2xl mx-auto">Leer kitesurfen of verbeter je skills met ervaren instructeurs. Boek snel en eenvoudig jouw lessen!</p>
        <a href="{{ route('packages.index') }}"
           class="inline-block bg-yellow-400 text-blue-900 font-semibold px-6 py-3 rounded-lg hover:bg-yellow-300 transition">Boek nu een les</a>
    </section>

    <!-- Features Section -->
    <main class="py-16 px-4 bg-blue-50">
        <section class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-semibold text-blue-900 mb-10">Waarom kiezen voor Windkracht-12?</h2>
            <div class="grid md:grid-cols-3 gap-8 text-left">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-xl mb-2">Veilig & Professioneel</h3>
                    <p>Onze ervaren instructeurs zorgen dat je veilig leert kitesurfen, ongeacht je niveau.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-xl mb-2">Flexibele lesplanning</h3>
                    <p>Boek jouw lessen wanneer het jou uitkomt, zonder gedoe met beschikbaarheid.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-xl mb-2">Overzicht & Controle</h3>
                    <p>Beheerders kunnen reserveringen makkelijk aanpassen en alles overzichtelijk bijhouden.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Success Popup -->
    @if(session('success'))
    <div id="popup" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center max-w-sm w-full">
            <p class="mb-4">{{ session('success') }}</p>
            <button id="closePopup" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800 transition">Sluiten</button>
        </div>
    </div>

    <script>
        const popup = document.getElementById('popup');
        const closeBtn = document.getElementById('closePopup');

        closeBtn.addEventListener('click', () => {
            popup.style.display = 'none';
        });

        setTimeout(() => {
            if (popup) popup.style.display = 'none';
        }, 5000);
    </script>
    @endif
</x-app-layout>
