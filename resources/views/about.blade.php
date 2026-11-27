@extends('layouts.app')

@section('title', 'Tentang Kami - BesurekAI')

@section('content')
<!-- Hero Section -->
<section class="relative h-[85vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img alt="Batik Besurek Background" class="w-full h-full object-cover scale-110 animate-[kenburns_25s_ease-in-out_infinite_alternate]" src="{{ asset('images/hero.png') }}">
        <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/55 to-[#9c9e9f]"></div>
    </div>
    <div class="relative z-10 max-w-[1200px] mx-auto px-6 text-center">
        <div class="flex flex-col items-center space-y-6 max-w-4xl mx-auto">
            <span class="inline-block px-5 py-2 rounded-full bg-black/30 backdrop-blur-md border border-white/20 text-heritageGold font-semibold tracking-[0.2em] uppercase text-xs" style="text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Warisan Budaya &amp; Teknologi</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight" style="text-shadow: 0 2px 8px rgba(0,0,0,0.7), 0 4px 20px rgba(0,0,0,0.4);">
                Menjembatani Tradisi Melalui <span class="text-heritageGold">Inovasi Digital</span>
            </h1>
            <p class="text-lg text-white leading-relaxed font-medium max-w-2xl" style="text-shadow: 0 1px 6px rgba(0,0,0,0.6);">
                BesurekAI hadir sebagai upaya konservasi digital untuk mengenali, mengklasifikasi, dan melestarikan kekayaan motif kaligrafi khas Bengkulu.
            </p>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-24 bg-white relative">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1 scroll-reveal">
                <div class="aspect-square rounded-[2rem] overflow-hidden shadow-2xl border border-gray-100">
                    <img alt="Batik Besurek Close-up" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuFSq8GnichT206oFTCDgNkTTBs-LpFJ7G-ORZGD33SbekNZWBjvTXOT5fr0O82yQJpWlrYIZvJxMbZX5EVsxmJBQmPm2AcvWPd3urBjgn-wa4fiH47IIX4Oq5dmjyZjtSut_nSJxT3145uFdtjK6Y8tPHcfgYtIXmStkGleiaVLQFTFNg_wpMl2ttb04le6vB2ALtMIOdEAQ_g7NpJRj_Ad8olDoRcyA_z9Xz-kfnXndiEM8Qr3X4yaB2oczgckaqAUEphEDeLQT1"/>
                </div>
            </div>
            <div class="order-1 md:order-2 space-y-12 scroll-reveal">
                <div class="space-y-6">
                    <h2 class="text-3xl font-bold text-heritageGreen border-l-4 border-heritageGold pl-6">Visi Kami</h2>
                    <p class="text-lg text-heritageGreen font-semibold italic">
                        "To preserve Bengkulu's heritage through digital innovation."
                    </p>
                    <p class="text-slate-600 leading-relaxed font-medium">
                        Kami bercita-cita menjadi garda terdepan dalam digitalisasi budaya, memastikan bahwa setiap guratan motif Besurek tetap dikenal dan dihargai oleh generasi mendatang di era kecerdasan buatan.
                    </p>
                </div>
                <div class="besurek-divider"></div>
                <div class="space-y-6">
                    <h2 class="text-3xl font-bold text-heritageGreen border-l-4 border-heritageGold pl-6">Misi Kami</h2>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-heritageGreen mt-1">verified</span>
                            <span class="text-slate-600 font-medium">Mengembangkan algoritma AI dengan akurasi tinggi untuk identifikasi motif Batik Besurek yang otentik.</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-heritageGreen mt-1">verified</span>
                            <span class="text-slate-600 font-medium">Menyediakan platform edukasi interaktif bagi masyarakat luas untuk mempelajari sejarah dan filosofi di balik setiap motif.</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-heritageGreen mt-1">verified</span>
                            <span class="text-slate-600 font-medium">Membangun database digital yang komprehensif sebagai referensi akademis dan budaya bagi peneliti serta pengrajin.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-24 bg-[#F0F2F5]">
    <div class="max-w-[1200px] mx-auto px-6">
        <div class="flex flex-col items-center mb-16 space-y-4">
            <h2 class="text-4xl font-bold text-heritageGreen">Tim Pengembang</h2>
            <div class="w-24 h-1.5 bg-heritageGold rounded-full"></div>
            <p class="text-slate-500 text-center max-w-xl font-medium">
                Sekelompok mahasiswa berdedikasi yang menggabungkan keahlian teknik informatika dengan rasa cinta terhadap budaya nusantara.
            </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Member 1 -->
            <div class="group scroll-reveal">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden mb-6">
                        <img alt="Ahmad Fauzi" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDl9XGjNSjnfMiYf1EImhnZrEc3x3UXzJTZ30Nf0ZLSnZmq7eHujNoF4xWIIzYw8x_O8PJW3iARPYLbYRvPSVD3aa1pDAO3aNbkj6CdrhbxiDVkgvpWA5U9HP_vEziH-7xWYYr43B4D3S1_DgTh3sZib1Pig6gEfjMx-ONk-pbc9AS6tCSUnZN6uIV9r_kpFGr8EblgNI7Fu5Q4AjhLTiPG71qw2IuL3RJUA5S605by__I3kQ-h7KccC1vhuhV84qTrltQkRBqM6UtN"/>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-800">Ahmad Fauzi</h3>
                        <p class="text-heritageGreen font-bold text-sm">Lead Developer</p>
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Informatics Engineering</p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-50 flex gap-4">
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">link</span>
                        </a>
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">code</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Member 2 -->
            <div class="group scroll-reveal" style="transition-delay: 100ms;">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden mb-6">
                        <img alt="Siti Rahma" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwcbRliw_UPlVA4BpEuvJYVHnocEe4dHS9xZAEq5TYkrC11Y-UfLtVuJmGkMGlvEeroNIi-ozFm1ifWG8svUxrSJcN1607X1ED-shpFmYG9blRiIj0_n20iJfyWu-hBIbrBINrBJu_EdPFXb-w6OgUDg_caNgfkUFvYr0DfLEg9R2CWVSGuILRf5iSugiHFx2R1PQYP4_pn30Vf_0xZXDbvaRPjJoAccKew4vgMmdkaT7SazBpufOZ7D_duEtebtrR8Ra-MxsOzF8P"/>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-800">Siti Rahma</h3>
                        <p class="text-heritageGreen font-bold text-sm">UI/UX Designer</p>
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Informatics Engineering</p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-50 flex gap-4">
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">palette</span>
                        </a>
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">link</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Member 3 -->
            <div class="group scroll-reveal" style="transition-delay: 200ms;">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden mb-6">
                        <img alt="Budi Santoso" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBj5uK8LENbmwhx80T8UkKhhUDWYe8rs4MIF8jM_3Da44JwCYnuNORzVCXncQGMNM_9MtEGi6lJDk2wvtRUQgRJc7boSFk4iah-N-9ozHcJ_EFPyNiThtUhtJtyF5A9xPGlzf9Zbj449xpebcVebjPLOOpq1KLvXExfTFcrrLz4KVv-fUFr5xyuKiF7854mqZnsHEH5o8eJoQa1IPJqoY20l6NiQSs_MsHBpCCfUDIg4Syv6ajb9JcPWLL3SrfGpMrHrHmMF8m0WtpQ"/>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-800">Budi Santoso</h3>
                        <p class="text-heritageGreen font-bold text-sm">ML Engineer</p>
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Informatics Engineering</p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-50 flex gap-4">
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">psychology</span>
                        </a>
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">code</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Member 4 -->
            <div class="group scroll-reveal" style="transition-delay: 300ms;">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden mb-6">
                        <img alt="Putri Ananda" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQ2Gd4wNA0aUdcJBgpJEChiLsVvW92LuGoHpXo2aBRCVs3uJMpNzCUgb_uykPhbvz88RhlhnqaROQt7SzfQ7bnK4e6p8atWNLeiirlcbZpZp_foYcKVNCFb-9sJodhppwhaIyfkGZ-I4GXrj19dxHfULFa7yk-1PwqxjXsaBBovz43RnriIfaufy6TqR-Ws5j1XXyXXSwffRAjGUAzWDW4o_Vc2Mo_6Rdl3Zodz2Awg6m9WQe1C42Rb1c9ykNvoz2JOClKELfpT1OG"/>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-800">Putri Ananda</h3>
                        <p class="text-heritageGreen font-bold text-sm">Data Scientist</p>
                        <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Informatics Engineering</p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-50 flex gap-4">
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">database</span>
                        </a>
                        <a class="text-slate-400 hover:text-heritageGreen transition-colors" href="#">
                            <span class="material-symbols-outlined">link</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quote Section -->
<section class="py-24 bg-heritageGreen text-white text-center">
    <div class="max-w-3xl mx-auto px-6">
        <span class="material-symbols-outlined text-5xl mb-6 text-heritageGold">format_quote</span>
        <blockquote class="text-2xl md:text-3xl font-bold leading-tight mb-8">
            "Teknologi tidak hadir untuk menggantikan tradisi, namun untuk memberikannya nafas baru di era digital."
        </blockquote>
        <p class="text-sm font-bold tracking-widest opacity-80 uppercase">— Tim BesurekAI</p>
    </div>
</section>
@endsection
