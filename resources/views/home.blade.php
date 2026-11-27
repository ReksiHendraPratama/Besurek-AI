@extends('layouts.app')

@section('title', 'BesurekAI - Melestarikan Warisan Bengkulu')

@section('content')
<!-- Hero Section -->
<section class="relative h-[85vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img alt="Batik Besurek Background" class="w-full h-full object-cover scale-110 animate-[kenburns_25s_ease-in-out_infinite_alternate]" src="{{ asset('images/hero.png') }}">
        <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/55 to-[#9c9e9f]"></div>
    </div>
    <div class="relative z-10 max-w-[1200px] mx-auto px-6 text-center">
        <div class="inline-block mb-6 px-5 py-2 rounded-full bg-black/30 backdrop-blur-md border border-white/20">
            <span class="text-heritageGold font-semibold tracking-[0.15em] uppercase text-xs" style="text-shadow: 0 1px 3px rgba(0,0,0,0.5);">🔍 Platform Deteksi Batik Besurek</span>
        </div>
        <h1 class="text-5xl md:text-6xl lg:text-7xl text-white mb-6 font-bold leading-tight" style="text-shadow: 0 2px 8px rgba(0,0,0,0.7), 0 4px 20px rgba(0,0,0,0.4);">
            Melestarikan Warisan Bengkulu <br/>
            <span class="text-heritageGold">dengan Teknologi AI</span>
        </h1>
        <p class="text-lg md:text-xl text-white max-w-2xl mx-auto mb-10 leading-relaxed font-medium" style="text-shadow: 0 1px 6px rgba(0,0,0,0.6);">
            Platform cerdas berbasis AI untuk mengenali dan melestarikan kekayaan motif Batik Besurek secara instan.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('detection') }}" class="bg-heritageGreen text-white px-10 py-4 rounded-xl font-bold shadow-lg hover:bg-opacity-90 hover:scale-105 active:scale-95 transition-all duration-300 border border-white/10">
                Mulai Deteksi
            </a>
            <a href="{{ route('education') }}" class="bg-white/15 backdrop-blur-md border border-white/30 text-white px-10 py-4 rounded-xl font-bold hover:bg-white/25 hover:scale-105 active:scale-95 transition-all duration-300" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5);">
                Pelajari Motif
            </a>
        </div>
    </div>
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce text-white/70">
        <span class="material-symbols-outlined text-4xl" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5);">expand_more</span>
    </div>
</section>

<!-- Feature Highlight -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="besurek-pattern-overlay absolute inset-0 opacity-40"></div>
    <div class="max-w-[1200px] mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Card 1 -->
            <div class="group p-8 rounded-2xl bg-softGray border border-borderGray hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 text-heritageGreen group-hover:bg-heritageGreen group-hover:text-white transition-colors duration-300">
                    <span class="material-symbols-outlined text-3xl">verified</span>
                </div>
                <h3 class="text-xl font-bold text-heritageGreen mb-3">Akurasi Tinggi</h3>
                <p class="text-gray-600 leading-relaxed">
                    Model AI kami dilatih dengan ribuan dataset motif Besurek untuk menjamin presisi deteksi yang luar biasa hingga 99%.
                </p>
            </div>
            <!-- Card 2 -->
            <div class="group p-8 rounded-2xl bg-softGray border border-borderGray hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 text-heritageGreen group-hover:bg-heritageGreen group-hover:text-white transition-colors duration-300">
                    <span class="material-symbols-outlined text-3xl">bolt</span>
                </div>
                <h3 class="text-xl font-bold text-heritageGreen mb-3">Analisis Cepat</h3>
                <p class="text-gray-600 leading-relaxed">
                    Proses identifikasi motif dilakukan secara real-time. Dapatkan hasil analisis dalam hitungan detik setelah mengunggah foto.
                </p>
            </div>
            <!-- Card 3 -->
            <div class="group p-8 rounded-2xl bg-softGray border border-borderGray hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 text-heritageGreen group-hover:bg-heritageGreen group-hover:text-white transition-colors duration-300">
                    <span class="material-symbols-outlined text-3xl">library_books</span>
                </div>
                <h3 class="text-xl font-bold text-heritageGreen mb-3">Database Motif Lengkap</h3>
                <p class="text-gray-600 leading-relaxed">
                    Koleksi komprehensif mulai dari motif Kaligrafi, Rafflesia, Burung Walet, hingga Rembulan tersedia dalam sistem kami.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-24 bg-[#F0F2F5]">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-heritageGreen mb-4">Cara Kerja Sistem</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Tiga langkah mudah untuk mengenal lebih dekat mahakarya budaya Bengkulu melalui lensa digital.</p>
        </div>
        <div class="relative">
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-borderGray -translate-y-1/2 z-0"></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                <!-- Step 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-white shadow-md border-4 border-emerald-50 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-heritageGreen text-3xl">upload</span>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">1. Upload Gambar</h4>
                    <p class="text-gray-500 px-4">Unggah foto kain atau pakaian Batik Besurek yang ingin Anda identifikasi.</p>
                </div>
                <!-- Step 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-white shadow-md border-4 border-emerald-50 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-heritageGreen text-3xl">psychology</span>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">2. Analisis AI</h4>
                    <p class="text-gray-500 px-4">Sistem cerdas akan memindai pola geometris dan elemen visual pada kain.</p>
                </div>
                <!-- Step 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-white shadow-md border-4 border-emerald-50 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-heritageGreen text-3xl">check_circle</span>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">3. Hasil Deteksi</h4>
                    <p class="text-gray-500 px-4">Terima nama motif beserta makna filosofis di balik corak tersebut.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 max-w-[1200px] mx-auto px-6 mb-24">
    <div class="rounded-[32px] bg-heritageGreen p-12 text-center text-white relative overflow-hidden group shadow-2xl">
        <div class="absolute inset-0 bg-heritageGold opacity-5 group-hover:opacity-10 transition-opacity"></div>
        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Menemukan Makna di Setiap Helai?</h2>
            <p class="text-emerald-100 max-w-lg mx-auto mb-10 text-lg">Gunakan teknologi masa kini untuk melestarikan tradisi masa lalu. Deteksi Batik Besurek Anda sekarang.</p>
            <button class="bg-white text-heritageGreen px-12 py-5 rounded-full font-bold text-lg shadow-xl hover:scale-105 active:scale-95 transition-transform">
                Mulai Sekarang
            </button>
        </div>
    </div>
</section>
@endsection
