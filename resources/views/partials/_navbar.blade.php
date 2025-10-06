<nav class="bg-blue-600 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold hover:text-yellow-400 transition">Windkracht-12</a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex md:items-center space-x-6">
                <a href="{{ url('/') }}" class="hover:text-yellow-400 transition">Home</a>
                <a href="{{ route('packages.index') }}" class="hover:text-yellow-400 transition">Boek een les</a>
                <!-- <a href="{{ route('availabilities.index') }}" class="hover:text-yellow-400 transition">Beschikbaarheid</a> -->
                <a href="{{ route('contacts.index') }}" class="hover:text-yellow-400 transition">Contact</a>
                <a href="{{ route('dashboard') }}" class="hover:text-yellow-400 transition font-semibold">ADMIN</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button id="mobile-menu-button" class="focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" 
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden bg-blue-500">
        <a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-blue-400 transition">Home</a>
        <a href="{{ route('packages.index') }}" class="block px-4 py-2 hover:bg-blue-400 transition">Boek een les</a>
        <!-- <a href="{{ route('availabilities.index') }}" class="block px-4 py-2 hover:bg-blue-400 transition">Beschikbaarheid</a> -->
        <a href="{{ route('contacts.index') }}" class="block px-4 py-2 hover:bg-blue-400 transition">Contact</a>
        <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-blue-400 transition font-semibold">ADMIN</a>
    </div>

    <script>
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        menuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</nav>
