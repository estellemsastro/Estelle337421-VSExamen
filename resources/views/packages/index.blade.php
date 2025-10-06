<x-app-layout>
    <div class="flex flex-col min-h-screen bg-gradient-to-b from-blue-50 to-blue-100">
        <!-- Main content -->
        <main class="flex-grow container mt-14 px-4 max-w-6xl mx-auto">
            <h1 class="text-4xl font-extrabold mb-12 text-center text-blue-800 tracking-wide">
                Kies jouw kitesurf pakket
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                @php
                    $packages = [
                        ['id' => 1, 'name' => 'Beginner', 'lessons' => 5, 'price' => 199, 'desc' => 'Leer de basis van kitesurfen in een veilige omgeving.'],
                        ['id' => 2, 'name' => 'Gevorderd', 'lessons' => 10, 'price' => 349, 'desc' => 'Verbeter je techniek en leer nieuwe tricks op het water.'],
                        ['id' => 3, 'name' => 'Pro', 'lessons' => 15, 'price' => 499, 'desc' => 'Word een echte pro met geavanceerde manoeuvres en controle.'],
                        ['id' => 4, 'name' => 'All-in', 'lessons' => 20, 'price' => 649, 'desc' => 'Het volledige kitesurfpakket: van beginner tot gevorderde skills.'],
                    ];
                @endphp

                @foreach ($packages as $package)
                <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8 flex flex-col justify-between border-2 border-transparent hover:border-blue-700 transform hover:-translate-y-2 hover:scale-105">
                    <h2 class="text-3xl font-bold text-blue-700 mb-3">{{ $package['name'] }}</h2>

                    <p class="text-gray-700 mb-4 text-sm">{{ $package['desc'] }}</p>

                    <div class="mb-6 space-y-1">
                        <p class="text-lg text-blue-900 font-medium">
                            <span class="font-bold text-blue-800">{{ $package['lessons'] }}</span> lessen
                        </p>
                        <p class="text-2xl font-extrabold text-blue-800">
                            €{{ number_format($package['price'], 2, ',', '.') }}
                        </p>
                    </div>

                    <a href="{{ route('subscriptions.create', ['package_id' => $package['id']]) }}"
                       class="inline-block bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold px-6 py-3 rounded-xl hover:from-blue-600 hover:to-teal-500 focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                        Kies dit pakket
                    </a>
                </div>
                @endforeach
            </div>
        </main>
    </div>
</x-app-layout>
