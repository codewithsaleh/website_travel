<nav class="fixed w-full top-0 z-50 transition-all duration-300 bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo Section -->
            <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
                <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-600/20 transform hover:scale-105 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold text-slate-800 tracking-tight">Travel<span class="text-blue-600">Kita</span></span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#" class="text-slate-600 hover:text-blue-600 font-medium transition-colors duration-300 text-sm uppercase tracking-wide">Beranda</a>
                <a href="#" class="text-slate-600 hover:text-blue-600 font-medium transition-colors duration-300 text-sm uppercase tracking-wide">Paket Wisata</a>
                <a href="#" class="text-slate-600 hover:text-blue-600 font-medium transition-colors duration-300 text-sm uppercase tracking-wide">Destinasi</a>
                <a href="#" class="text-slate-600 hover:text-blue-600 font-medium transition-colors duration-300 text-sm uppercase tracking-wide">Tentang</a>
                <a href="https://wa.me/62812345678" class="group bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-full font-semibold transition-all duration-300 shadow-[0_4px_14px_0_rgba(37,99,235,0.39)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.23)] hover:-translate-y-0.5 flex items-center gap-2">
                    <span>Hubungi Kami</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button class="text-slate-600 hover:text-blue-600 focus:outline-none p-2" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full left-0 shadow-lg">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="#" class="block px-3 py-3 rounded-lg text-base font-medium text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">Beranda</a>
            <a href="#" class="block px-3 py-3 rounded-lg text-base font-medium text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">Paket Wisata</a>
            <a href="#" class="block px-3 py-3 rounded-lg text-base font-medium text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">Destinasi</a>
            <a href="#" class="block px-3 py-3 rounded-lg text-base font-medium text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors">Tentang Kami</a>
            <div class="pt-4">
                <a href="https://wa.me/62812345678" class="block w-full text-center bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</nav>