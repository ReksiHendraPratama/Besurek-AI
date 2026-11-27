@extends('layouts.app')

@section('title', 'Pusat Edukasi | BesurekAI')

@section('content')
<div class="pt-16 pb-24">
    <!-- Header Section -->
    <div class="max-w-4xl mx-auto px-margin-mobile text-center mb-16">
        <div class="inline-flex items-center gap-2 px-4 py-1 bg-white border border-gray-100 rounded-full mb-6 shadow-sm">
            <span class="material-symbols-outlined text-heritageGreen text-sm">menu_book</span>
            <span class="text-[10px] font-bold uppercase tracking-widest text-heritageGreen">Ensiklopedia Warisan</span>
        </div>
        <h2 class="font-display-lg text-4xl md:text-5xl text-heritageGreen mb-6 leading-tight font-bold">
            Mengenal Lebih Dekat 13 Motif Batik Besurek
        </h2>
        <p class="text-gray-500 text-body-lg max-w-3xl mx-auto leading-relaxed">
            Menjelajahi keindahan kaligrafi Arab yang dipadukan dengan kearifan flora Bengkulu melalui teknologi pelestarian digital.
        </p>
    </div>

    <div class="max-w-[1200px] mx-auto px-6 space-y-20">
        <!-- Featured Feature Section - Updated to match Dashboard styling -->
        <section class="bg-white rounded-2xl p-8 md:p-12 border border-gray-100 shadow-sm flex flex-col lg:flex-row gap-12 items-center">
            <div class="lg:w-1/2 space-y-8">
                <h3 class="font-headline-lg text-3xl font-bold text-heritageGreen">Koleksi Digital Terpadu</h3>
                <p class="text-gray-500 text-body-lg leading-relaxed">
                    Kami mengkurasi 13 variasi motif tradisional yang masing-masing membawa pesan spiritual dan identitas lokal yang mendalam. Gunakan kamera Anda untuk mengidentifikasi motif-motif ini secara real-time.
                </p>
                <button class="bg-heritageGreen text-white px-8 py-4 rounded-xl font-bold flex items-center gap-3 hover:bg-opacity-95 transition-all shadow-md group">
                    <span class="material-symbols-outlined group-hover:rotate-12 transition-transform">camera_enhance</span>
                    Mulai Deteksi AI
                </button>
            </div>
            <div class="lg:w-1/2 relative bg-[#2a231f] p-4 rounded-2xl shadow-xl">
                <div class="grid grid-cols-4 gap-2">
                    <!-- Simulated Grid from Reference using Local Assets -->
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/kembang melati.jpeg') }}" alt="Kembang Melati"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/kembang cempaka.jpeg') }}" alt="Kembang Cempaka"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/burung kuau.jpeg') }}" alt="Burung Kuau"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/Burung Punai.jpeg') }}" alt="Burung Punai"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/Gajah Seblat.jpeg') }}" alt="Gajah Seblat"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/dol.jpeg') }}" alt="Alat Musik Dol"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/kaligrafi.jpeg') }}" alt="Kaligrafi Arab"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/kaligrafi lawas.jpeg') }}" alt="Kaligrafi Lawas"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/pohon hayat.jpeg') }}" alt="Pohon Hayat"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/rafflesia.jpeg') }}" alt="Rafflesia Arnoldi"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/rembulan.jpeg') }}" alt="Rembulan"/>
                    </div>
                    <div class="aspect-square bg-white/5 rounded border border-white/10 overflow-hidden">
                        <img class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity duration-300" src="{{ asset('images/kembang cengkeh.jpeg') }}" alt="Bunga Cengkeh"/>
                    </div>
                </div>
                <div class="mt-4 text-[10px] font-bold text-white/40 tracking-widest uppercase">
                    VISUAL REFERENCE: Indonesian Heritage Archive v1.0
                </div>
            </div>
        </section>

        <!-- Motif Grid Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 01 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 01</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/kembang melati.jpeg') }}" alt="Kembang Melati"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Kembang Melati</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Melambangkan kesucian dan keanggunan, dipadukan dengan huruf Alif.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 02 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 02</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/kembang cempaka.jpeg') }}" alt="Kembang Cempaka"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Kembang Cempaka</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Melambangkan keindahan dan keharuman abadi yang dihargai masyarakat Bengkulu.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 03 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 03</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/burung kuau.jpeg') }}" alt="Burung Kuau"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Burung Kuau</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Motif burung kuau eksotis Bengkulu dengan bulu ekor indah berhiaskan kaligrafi.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 04 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 04</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/Burung Punai.jpeg') }}" alt="Burung Punai"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Burung Punai</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Burung khas Sumatera yang melambangkan keharmonisan dan kedamaian alam lokal.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 05 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 05</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/Gajah Seblat.jpeg') }}" alt="Gajah Seblat"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Gajah Seblat</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Simbol kekuatan dan perlindungan satwa endemik Bengkulu dalam paduan motif Besurek.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 06 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 06</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/dol.jpeg') }}" alt="Alat Musik Dol"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Alat Musik Dol</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Representasi alat musik tradisional Bengkulu yang dinamis dan berenergi tinggi.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 07 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 07</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/rafflesia.jpeg') }}" alt="Rafflesia Arnoldi"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Rafflesia Arnoldi</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Bunga ikonik kebanggaan Bengkulu berpadu harmonis dengan aksara kaligrafi.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 08 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 08</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/rembulan.jpeg') }}" alt="Rembulan"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Rembulan</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Representasi kosmik bulan sabit dan bintang yang melambangkan arah dan harapan.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 09 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 09</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/kaligrafi.jpeg') }}" alt="Kaligrafi Arab"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Kaligrafi Arab</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Seni kaligrafi Arab yang mengalir anggun mengekspresikan nilai spiritual yang mendalam.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 10 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 10</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/kaligrafi lawas.jpeg') }}" alt="Kaligrafi Lawas"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Kaligrafi Lawas</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Motif kaligrafi kuno warisan leluhur yang menyimpan pesan sejarah peradaban Bengkulu.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 11 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 11</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/pohon hayat.jpeg') }}" alt="Pohon Hayat"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Pohon Hayat</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Simbol kehidupan abadi, perlindungan, dan keseimbangan semesta.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 12 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 12</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/kembang cengkeh.jpeg') }}" alt="Bunga Cengkeh"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Bunga Cengkeh</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Penghormatan terhadap kekayaan alam rempah-rempah yang melimpah di tanah Bengkulu.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 13 -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col group hover:shadow-md hover:border-heritageGreen/30 transition-all">
                <div class="flex justify-between items-start mb-6">
                    <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Motif 13</span>
                </div>
                <div class="w-full aspect-video rounded-xl overflow-hidden mb-6 bg-gray-50 flex items-center justify-center">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('images/burung kuau_1.jpeg') }}" alt="Burung Kuau Varian"/>
                </div>
                <div class="mt-2">
                    <h4 class="font-headline-md text-lg text-heritageGreen font-bold mb-2">Burung Kuau Varian</h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">Varian motif burung kuau dengan detail kaligrafi yang lebih kompleks dan dinamis.</p>
                    <a class="inline-flex items-center gap-2 text-xs font-bold text-heritageGreen hover:text-heritageGold transition-colors" href="#">
                        Pelajari Filosofi
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
