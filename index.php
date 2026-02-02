<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Kita - Eksplorasi Tanpa Batas</title>
    <link href="./assets/css/output.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <?php include 'includes/header.php'; ?>

    <!-- Hero Section with Slider -->
    <div class="relative h-screen w-full overflow-hidden" id="home">
        <!-- Slider Container -->
        <div id="slider" class="relative h-full w-full">
            <!-- Slide 1 -->
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100 z-10 slide">
                <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=2088&auto=format&fit=crop" class="object-cover w-full h-full" alt="Wisata Bali">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center">
                    <div class="max-w-4xl px-4 animate-fade-in-up">
                        <span class="inline-block py-1 px-3 rounded-full bg-blue-600/20 text-blue-400 text-sm font-semibold mb-4 backdrop-blur-sm border border-blue-500/30">Destinasi Terpopuler</span>
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">Jelajahi Surga <span class="text-blue-500">Tropis</span></h1>
                        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto">Temukan keindahan alam yang belum terjamah dan budaya yang memukau di setiap sudut nusantara.</p>
                        <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg hover:shadow-blue-600/40 inline-flex items-center gap-2">
                            Mulai Petualangan
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0 slide">
                <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=2070&auto=format&fit=crop" class="object-cover w-full h-full" alt="Wisata Gunung">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center">
                    <div class="max-w-4xl px-4">
                         <span class="inline-block py-1 px-3 rounded-full bg-green-600/20 text-green-400 text-sm font-semibold mb-4 backdrop-blur-sm border border-green-500/30">Wisata Alam</span>
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">Kedamaian di <span class="text-green-500">Puncak</span></h1>
                        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto">Rasakan udara segar dan pemandangan menakjubkan dari pegunungan tertinggi.</p>
                        <a href="#" class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg hover:shadow-green-600/40 inline-flex items-center gap-2">
                            Lihat Paket Gunung
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0 slide">
                <img src="https://images.unsplash.com/photo-1516815231560-8f41ec531527?q=80&w=2067&auto=format&fit=crop" class="object-cover w-full h-full" alt="Wisata Pantai">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center">
                    <div class="max-w-4xl px-4">
                        <span class="inline-block py-1 px-3 rounded-full bg-cyan-600/20 text-cyan-400 text-sm font-semibold mb-4 backdrop-blur-sm border border-cyan-500/30">Eksotisme Laut</span>
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">Selami Birunya <span class="text-cyan-500">Samudra</span></h1>
                        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto">Nikmati keindahan bawah laut dengan terumbu karang yang mempesona.</p>
                        <a href="#" class="bg-cyan-600 hover:bg-cyan-700 text-white px-8 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg hover:shadow-cyan-600/40 inline-flex items-center gap-2">
                            Wisata Bahari
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
             <!-- Slide 4 -->
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0 slide">
                <img src="https://images.unsplash.com/photo-1548560781-a7a07d9d33db?q=80&w=2000&auto=format&fit=crop" class="object-cover w-full h-full" alt="Wisata Budaya">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center">
                    <div class="max-w-4xl px-4">
                        <span class="inline-block py-1 px-3 rounded-full bg-amber-600/20 text-amber-400 text-sm font-semibold mb-4 backdrop-blur-sm border border-amber-500/30">Kekayaan Budaya</span>
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">Warisan <span class="text-amber-500">Nusantara</span></h1>
                        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto">Pelajari sejarah dan tradisi unik yang tak ternilai harganya.</p>
                        <a href="#" class="bg-amber-600 hover:bg-amber-700 text-white px-8 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg hover:shadow-amber-600/40 inline-flex items-center gap-2">
                             Jelajahi Budaya
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <button id="prevBtn" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white p-3 rounded-full transition focus:outline-none hidden md:block group border border-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button id="nextBtn" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white p-3 rounded-full transition focus:outline-none hidden md:block group border border-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Indicators -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <button class="indicator w-12 h-1 bg-white rounded-full transition-all duration-300 opacity-100" data-slide="0"></button>
            <button class="indicator w-3 h-1 bg-white/50 rounded-full transition-all duration-300 hover:bg-white" data-slide="1"></button>
            <button class="indicator w-3 h-1 bg-white/50 rounded-full transition-all duration-300 hover:bg-white" data-slide="2"></button>
            <button class="indicator w-3 h-1 bg-white/50 rounded-full transition-all duration-300 hover:bg-white" data-slide="3"></button>
        </div>
    </div>

    <!-- Features Section -->
    <section class="py-24 bg-purple-50 relative overflow-hidden lg:px-20">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-blue-50 blur-3xl opacity-50"></div>
            <div class="absolute top-1/2 right-0 w-64 h-64 rounded-full bg-orange-50 blur-3xl opacity-50"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold uppercase tracking-wider text-sm">Mengapa Memilih Kami?</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-3 mb-4">Pengalaman Wisata Tak Terlupakan</h2>
                <p class="text-gray-600 text-lg">Kami berdedikasi untuk memberikan layanan perjalanan terbaik dengan standar keamanan dan kenyamanan tinggi untuk liburan impian Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-white rounded-2xl p-8 border-b-4 shadow-lg hover:border-blue-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Terbaik</h3>
                    <p class="text-gray-500 leading-relaxed">Jaminan harga jujur tanpa biaya tersembunyi. Dapatkan nilai terbaik untuk setiap rupiah yang Anda keluarkan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white rounded-2xl p-8 border-b-4 shadow-lg hover:border-orange-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-orange-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Aman & Terpercaya</h3>
                    <p class="text-gray-500 leading-relaxed">Keamanan Anda adalah prioritas kami. Kami bekerja sama dengan mitra asuransi & lokal terpercaya.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white rounded-2xl p-8 border-b-4 shadow-lg hover:border-green-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Destinasi Eksklusif</h3>
                    <p class="text-gray-500 leading-relaxed">Akses ke lokasi tersembunyi dan pengalaman otentik yang jarang diketahui turis biasa.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-white rounded-2xl p-8 border-b-4 shadow-lg hover:border-purple-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Layanan 24/7</h3>
                    <p class="text-gray-500 leading-relaxed">Tim support kami siap membantu Anda kapanpun dan dimanapun Anda membutuhkan bantuan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tour Packages Section -->
    <section class="py-24 bg-purple-50 lg:px-20" id="packages">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold uppercase tracking-wider text-sm">Destinasi Pilihan</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-3 mb-4">Paket Wisata Terpopuler</h2>
                <p class="text-gray-600 text-lg">Temukan paket liburan impian Anda dengan harga terbaik dan fasilitas lengkap.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Package 1: Bali -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1000&auto=format&fit=crop" alt="Bali Paradise" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-600 shadow-sm">
                            4D3N
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-yellow-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </span>
                            <span class="text-sm text-gray-500 font-medium">4.8 (450+ Terjual)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Bali Paradise</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Nikmati keindahan pantai dan budaya Bali yang mempesona dalam satu paket lengkap.</p>
                        <div class="flex items-end justify-between mb-6">
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Mulai dari</p>
                                <p class="text-2xl font-bold text-blue-600">Rp 3.500k</p>
                            </div>
                        </div>
                        <a href="https://wa.me/62812345678?text=Halo%20TravelKita,%20saya%20tertarik%20booking%20paket%20Bali%20Paradise" target="_blank" class="block w-full text-center bg-gray-900 hover:bg-blue-600 text-white font-semibold py-3 rounded-xl transition-colors duration-300">
                            Booking Sekarang
                        </a>
                    </div>
                </div>

                <!-- Package 2: Labuan Bajo -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1596423736735-a7458f3317df?q=80&w=1000&auto=format&fit=crop" alt="Labuan Bajo" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-600 shadow-sm">
                            3D2N
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-yellow-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </span>
                            <span class="text-sm text-gray-500 font-medium">4.9 (200+ Terjual)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Labuan Bajo Trip</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Jelajahi pulau Komodo dan pantai pink yang ikonik dengan kapal phinisi mewah.</p>
                        <div class="flex items-end justify-between mb-6">
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Mulai dari</p>
                                <p class="text-2xl font-bold text-blue-600">Rp 5.200k</p>
                            </div>
                        </div>
                        <a href="https://wa.me/62812345678?text=Halo%20TravelKita,%20saya%20tertarik%20booking%20paket%20Labuan%20Bajo%20Trip" target="_blank" class="block w-full text-center bg-gray-900 hover:bg-blue-600 text-white font-semibold py-3 rounded-xl transition-colors duration-300">
                            Booking Sekarang
                        </a>
                    </div>
                </div>

                <!-- Package 3: Raja Ampat -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1515888314450-78543e1193bd?q=80&w=1000&auto=format&fit=crop" alt="Raja Ampat" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-600 shadow-sm">
                            5D4N
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-yellow-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </span>
                            <span class="text-sm text-gray-500 font-medium">5.0 (150+ Terjual)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Explore Raja Ampat</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Surga penyelam dunia dengan keanekaragaman hayati laut terkaya di bumi.</p>
                        <div class="flex items-end justify-between mb-6">
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Mulai dari</p>
                                <p class="text-2xl font-bold text-blue-600">Rp 8.900k</p>
                            </div>
                        </div>
                        <a href="https://wa.me/62812345678?text=Halo%20TravelKita,%20saya%20tertarik%20booking%20paket%20Explore%20Raja%20Ampat" target="_blank" class="block w-full text-center bg-gray-900 hover:bg-blue-600 text-white font-semibold py-3 rounded-xl transition-colors duration-300">
                            Booking Sekarang
                        </a>
                    </div>
                </div>

                <!-- Package 4: Jogja -->
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?q=80&w=1000&auto=format&fit=crop" alt="Jogja Cultural" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-600 shadow-sm">
                            3D2N
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-yellow-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </span>
                            <span class="text-sm text-gray-500 font-medium">4.7 (600+ Terjual)</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Jogja Cultural Trip</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Rasakan suasana kota pelajar, kuliner gudeg, dan kemegahan Candi Borobudur.</p>
                        <div class="flex items-end justify-between mb-6">
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Mulai dari</p>
                                <p class="text-2xl font-bold text-blue-600">Rp 1.800k</p>
                            </div>
                        </div>
                        <a href="https://wa.me/62812345678?text=Halo%20TravelKita,%20saya%20tertarik%20booking%20paket%20Jogja%20Cultural%20Trip" target="_blank" class="block w-full text-center bg-gray-900 hover:bg-blue-600 text-white font-semibold py-3 rounded-xl transition-colors duration-300">
                            Booking Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Gallery Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4 mb-12">
            <div class="text-center max-w-3xl mx-auto">
                <span class="text-blue-600 font-bold uppercase tracking-wider text-sm">Galeri Perjalanan</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-3">Momen Berharga Sahabat Travel</h2>
            </div>
        </div>

        <!-- Marquee Container -->
        <div class="relative w-full overflow-hidden">
             <!-- Gradient Overlay Left & Right -->
            <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-white to-transparent z-10"></div>

            <div class="flex animate-marquee hover:[animation-play-state:paused] gap-6 w-max">
                <!-- Original Set -->
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1540206351-d6465b3ac5c1?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 1">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1512100356356-de1b84283e18?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 2">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                     <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 3">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 4">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1472396961693-142e6e596e35?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 5">
                </div>
                 <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 6">
                </div>

                <!-- Clone Set (For seamless loop) -->
                 <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1540206351-d6465b3ac5c1?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 1">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1512100356356-de1b84283e18?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 2">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                     <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 3">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 4">
                </div>
                <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1472396961693-142e6e596e35?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 5">
                </div>
                 <div class="relative w-72 h-96 rounded-2xl overflow-hidden shadow-lg transform transition-transform duration-300 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gallery 6">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-purple-500 relative overflow-hidden px-20">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
            </svg>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center text-white">
                <!-- Stat 1 -->
                <div class="p-6">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-5xl font-bold mb-2">15,000+</h3>
                    <p class="text-blue-100 font-medium tracking-wide uppercase text-sm">Wisatawan Bahagia</p>
                </div>

                <!-- Stat 2 -->
                <div class="p-6">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-5xl font-bold mb-2">50+</h3>
                    <p class="text-blue-100 font-medium tracking-wide uppercase text-sm">Destinasi Eksotis</p>
                </div>

                <!-- Stat 3 -->
                <div class="p-6">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-5xl font-bold mb-2">24,000+</h3>
                    <p class="text-blue-100 font-medium tracking-wide uppercase text-sm">Pemesanan Selesai</p>
                </div>

                <!-- Stat 4 -->
                <div class="p-6">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-5xl font-bold mb-2">100+</h3>
                    <p class="text-blue-100 font-medium tracking-wide uppercase text-sm">Paket Wisata</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-purple-50 px-20">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold uppercase tracking-wider text-sm">Testimoni</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-3 mb-4">Apa Kata Mereka?</h2>
                <p class="text-gray-600 text-lg">Cerita pengalaman seru dari para pelanggan setia kami yang telah menjelajahi indahnya Indonesia.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="flex items-center gap-1 mb-6">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed italic">"Pelayanan luar biasa! Trip ke Labuan Bajo benar-benar magical. Guide sangat ramah dan profesional, kapal phinisinya juga nyaman banget."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=150&auto=format&fit=crop" class="w-12 h-12 rounded-full object-cover" alt="Sarah J.">
                        <div>
                            <h4 class="font-bold text-gray-900">Sarah Wijaya</h4>
                            <p class="text-sm text-gray-400">Jakarta, Indonesia</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="flex items-center gap-1 mb-6">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed italic">"TravelKita membantu saya merencanakan honeymoon yang sempurna di Bali. Akomodasi top notch dan itinerary yang sangat fleksibel."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150&auto=format&fit=crop" class="w-12 h-12 rounded-full object-cover" alt="Budi S.">
                        <div>
                            <h4 class="font-bold text-gray-900">Budi Santoso</h4>
                            <p class="text-sm text-gray-400">Surabaya, Indonesia</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="flex items-center gap-1 mb-6">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed italic">"Harga sangat transparan dan affordable. Guide lokalnya sangat berpengetahuan tentang sejarah Candi Borobudur."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150&auto=format&fit=crop" class="w-12 h-12 rounded-full object-cover" alt="Jessica M.">
                        <div>
                            <h4 class="font-bold text-gray-900">Jessica Mila</h4>
                            <p class="text-sm text-gray-400">Bandung, Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        const slides = document.querySelectorAll('.slide');
        const indicators = document.querySelectorAll('.indicator');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('opacity-0', 'z-0');
                    slide.classList.add('opacity-100', 'z-10');
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0');
                }
            });

            indicators.forEach((indicator, i) => {
                if (i === index) {
                    indicator.classList.remove('w-3', 'bg-white/50');
                    indicator.classList.add('w-12', 'bg-white', 'opacity-100');
                } else {
                    indicator.classList.remove('w-12', 'bg-white', 'opacity-100');
                    indicator.classList.add('w-3', 'bg-white/50');
                }
            });
            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function prevSlide() {
            let prev = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prev);
        }

        function startSlideShow() {
            slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
        }

        function stopSlideShow() {
            clearInterval(slideInterval);
        }

        nextBtn.addEventListener('click', () => {
            stopSlideShow();
            nextSlide();
            startSlideShow();
        });

        prevBtn.addEventListener('click', () => {
            stopSlideShow();
            prevSlide();
            startSlideShow();
        });

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                stopSlideShow();
                showSlide(index);
                startSlideShow();
            });
        });

        // Initialize
        startSlideShow();
    </script>
</body>
</html>