@extends('layouts.app')
@section('title', 'GlaucoScan - Deteksi Glaukoma')

@section('content')
<!-- Hero Section -->
<section class="pt-40 pb-20 px-6 text-center">
    <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6 leading-tight">
        Deteksi Glaukoma <br> 
        <span class="text-zinc-500">Lebih Awal, Lebih Aman.</span>
    </h1>
    <p class="max-w-xl mx-auto text-zinc-400 text-lg mb-10 leading-relaxed">
        Sistem deteksi glaukoma berbasis Machine Learning yang menganalisis citra fundus mata secara cepat, akurat, dan mudah digunakan.
    </p>
    <div class="flex justify-center gap-4">
        <button class="bg-white text-zinc-950 px-8 py-4 rounded-2xl font-bold hover:scale-105 transition">Mulai Deteksi</button>
        <button class="glass-card px-8 py-4 rounded-2xl font-bold hover:bg-zinc-800 transition">Cara Kerja</button>
    </div>
</section>

<!-- Tim Section -->
<section class="py-24 px-6 max-w-6xl mx-auto">
    <div class="mb-12">
        <h2 class="text-3xl font-bold mb-2 italic">Tim Pengembang</h2>
        <p class="text-zinc-500 italic text-sm underline decoration-blue-500 underline-offset-4">Di balik sistem deteksi GlaucoScan</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Profile 1 -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-blue-500/50 transition-all group">
            <img src="https://ui-avatars.com/api/?name=Malakul+Kabir&background=0ea5e9&color=fff" class="w-16 h-16 rounded-2xl mb-6 group-hover:rotate-6 transition" alt="Kabir">
            <h3 class="text-xl font-bold">Malakul Kabir</h3>
            <p class="text-blue-400 text-xs mb-4 font-mono">ML Engineer & Fullstack</p>
            <p class="text-zinc-500 text-sm leading-relaxed mb-6">Mahasiswa PENS yang mengembangkan model klasifikasi glaukoma berbasis deep learning dan integrasi sistemnya.</p>
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
            </div>
        </div>

        <!-- Profile 2 -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-cyan-500/50 transition-all group">
            <img src="https://ui-avatars.com/api/?name=GlaucoScan+AI&background=10b981&color=fff" class="w-16 h-16 rounded-2xl mb-6 group-hover:rotate-6 transition" alt="AI">
            <h3 class="text-xl font-bold">GlaucoScan AI</h3>
            <p class="text-green-400 text-xs mb-4 font-mono">Model Deteksi Otomatis</p>
            <p class="text-zinc-500 text-sm leading-relaxed mb-6">Model AI yang dilatih dari ribuan citra fundus untuk mendeteksi tanda-tanda glaukoma secara otomatis.</p>
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
            </div>
        </div>

        <!-- Profile 3 -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-zinc-500/50 transition-all border-dashed border-2 flex flex-col items-center justify-center text-center opacity-60">
            <div class="w-12 h-12 rounded-full border border-zinc-700 flex items-center justify-center mb-4 text-2xl">+</div>
            <p class="font-bold text-sm">Anggota Tim</p>
            <p class="text-xs text-zinc-500">Slot kolaborator tersedia</p>
        </div>
    </div>
</section>

<!-- Section Keunggulan -->
<section class="py-24 bg-zinc-900/30">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-6">Akurasi <span class="text-blue-500 italic underline">tinggi</span>, proses cepat.</h2>
                <p class="text-zinc-400 mb-8">Model kami dilatih menggunakan dataset fundus terstandarisasi dan mampu mengklasifikasikan kondisi mata dalam hitungan detik.</p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Klasifikasi berbasis CNN / Deep Learning</li>
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Upload citra fundus langsung dari browser</li>
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Hasil analisis tersimpan di riwayat akun</li>
                </ul>
            </div>
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-600 blur opacity-25 rounded-[2rem]"></div>
                <div class="relative glass-card aspect-video rounded-[2rem] flex items-center justify-center font-mono text-xs text-blue-500">
                    // glaucoma_model.py <br>
                    prediction = model.predict(fundus_image)
                </div>
            </div>
        </div>
    </div>
</section>
@endsection