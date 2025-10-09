<nav class="bg-gray-900/70 backdrop-blur-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-3">
            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-white">TopUp Market</a>

            {{-- Search Bar --}}
            <div class="hidden md:block w-1/3">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none">
                            <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <input type="text" class="w-full bg-gray-800 text-white placeholder-gray-400 border border-gray-700 rounded-full py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cari game...">
                </div>
            </div>

            {{-- Auth Buttons --}}
            <div class="flex items-center space-x-4">
                <a href="#" class="text-white font-semibold px-4 py-2 rounded-md hover:bg-gray-700">Masuk</a>
                <a href="#" class="bg-blue-600 text-white font-semibold px-4 py-2 rounded-md hover:bg-blue-700">Daftar</a>
            </div>
        </div>
    </div>
</nav>