@extends('layouts.app')
@section('title', 'About Lavirix')

@section('content')
<!-- Hero Section About -->
<section class="pt-40 pb-20 px-6 max-w-6xl mx-auto text-center">
    <div class="inline-flex items-center gap-2 px-4 py-2 bg-zinc-900 border border-zinc-800 rounded-full mb-8">
        <span class="text-[10px] font-bold text-blue-400 uppercase tracking-[0.2em]">Our Story</span>
    </div>
    <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-8">
        We build <span class="text-blue-500">software</span> that <br>
        <span class="text-zinc-500 italic">feels like magic.</span>
    </h1>
    <p class="max-w-2xl mx-auto text-zinc-400 text-lg leading-relaxed">
        Lavirix bermula dari sebuah ambisi untuk menciptakan solusi digital yang tidak hanya berfungsi, tapi juga menginspirasi.
    </p>
</section>

<!-- Vision & Mission (Scrollable Content) -->
<section class="py-20 px-6 max-w-6xl mx-auto">
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="glass-card p-10 rounded-[3rem] border-blue-500/10">
            <h2 class="text-3xl font-bold mb-6 italic text-white">Visi Kami</h2>
            <p class="text-zinc-400 leading-relaxed mb-6">
                Menjadi katalisator transformasi digital bagi UMKM dan pelajar di Indonesia melalui teknologi yang inklusif, aman, dan berperforma tinggi.
            </p>
            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 bg-zinc-900/50 rounded-2xl border border-zinc-800">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Inovasi Tanpa Batas</p>
                        <p class="text-xs text-zinc-500">Selalu mengeksplorasi teknologi terbaru untuk solusi terbaik.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute -inset-4 bg-gradient-to-r from-blue-600 to-cyan-400 rounded-[3rem] blur opacity-20 group-hover:opacity-30 transition"></div>
            <div class="relative glass-card aspect-square rounded-[3rem] flex items-center justify-center overflow-hidden">
                <!-- Image of abstract tech pattern -->
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
                <div class="text-center p-8">
                    <div class="text-6xl mb-4 font-bold text-blue-500 opacity-20">Lavirix.</div>
                    <p class="text-sm font-mono text-zinc-500 uppercase tracking-widest italic">Est. 2024</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section (Cards) -->
<section class="py-24 px-6 max-w-6xl mx-auto">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold mb-4">Prinsip Kerja Kami</h2>
        <p class="text-zinc-500">Nilai-nilai yang kami tanamkan di setiap baris kode.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        <!-- Value 1 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-blue-500/50 transition">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Keamanan Utama</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Keamanan data bukan sekadar fitur, tapi fondasi dari setiap aplikasi yang kami bangun.
            </p>
        </div>

        <!-- Value 2 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-cyan-500/50 transition">
                <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Performa Maksimal</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Aplikasi yang cepat adalah aplikasi yang menyenangkan. Kami mengoptimalkan setiap milidetik.
            </p>
        </div>

        <!-- Value 3 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-emerald-500/50 transition">
                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Desain Intuitif</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Antarmuka yang bersih dan mudah digunakan membantu pengguna mencapai tujuan mereka lebih cepat.
            </p>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 px-6 max-w-4xl mx-auto text-center">
    <div class="glass-card p-12 rounded-[3rem] bg-gradient-to-b from-blue-600/10 to-transparent border-blue-500/20">
        <h2 class="text-4xl font-bold mb-6 italic text-white underline decoration-blue-500/30 underline-offset-8">Siap membuat sesuatu yang luar biasa?</h2>
        <p class="text-zinc-400 mb-10 max-w-lg mx-auto">
            Mari diskusikan bagaimana Lavirix bisa membantu mempercepat pertumbuhan ide digital Anda.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="px-10 py-5 bg-white text-zinc-950 rounded-2xl font-bold hover:scale-105 transition shadow-xl shadow-white/5">
                Hubungi Kami
            </a>
            <a href="{{ route('home') }}" class="px-10 py-5 glass-card rounded-2xl font-bold hover:bg-zinc-800 transition">
                Lihat Proyek
            </a>
        </div>
    </div>
</section>
@endsection