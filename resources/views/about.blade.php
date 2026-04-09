@extends('layouts.app')
@section('title', 'Tentang GlaucoScan')

@section('content')
<!-- Hero Section About -->
<section class="pt-40 pb-20 px-6 max-w-6xl mx-auto text-center">
    <div class="inline-flex items-center gap-2 px-4 py-2 bg-zinc-900 border border-zinc-800 rounded-full mb-8">
        <span class="text-[10px] font-bold text-blue-400 uppercase tracking-[0.2em]">Tentang Kami</span>
    </div>
    <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-8">
        Teknologi <span class="text-blue-500">AI</span> untuk <br>
        <span class="text-zinc-500 italic">kesehatan mata Anda.</span>
    </h1>
    <p class="max-w-2xl mx-auto text-zinc-400 text-lg leading-relaxed">
        GlaucoScan lahir dari kepedulian terhadap tingginya kasus kebutaan akibat glaukoma yang terlambat terdeteksi di Indonesia.
    </p>
</section>

<!-- Vision & Mission -->
<section class="py-20 px-6 max-w-6xl mx-auto">
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="glass-card p-10 rounded-[3rem] border-blue-500/10">
            <h2 class="text-3xl font-bold mb-6 italic text-white">Visi Kami</h2>
            <p class="text-zinc-400 leading-relaxed mb-6">
                Menjadi solusi deteksi dini glaukoma yang mudah diakses oleh seluruh masyarakat Indonesia, sehingga risiko kebutaan permanen dapat dicegah sedini mungkin.
            </p>
            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 bg-zinc-900/50 rounded-2xl border border-zinc-800">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Deteksi Lebih Awal</p>
                        <p class="text-xs text-zinc-500">Membantu pasien mengetahui kondisi mata sebelum terlambat ditangani.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative group">
            <div class="absolute -inset-4 bg-gradient-to-r from-blue-600 to-cyan-400 rounded-[3rem] blur opacity-20 group-hover:opacity-30 transition"></div>
            <div class="relative glass-card aspect-square rounded-[3rem] flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
                <div class="text-center p-8">
                    <div class="text-6xl mb-4 font-bold text-blue-500 opacity-20">GlaucoScan.</div>
                    <p class="text-sm font-mono text-zinc-500 uppercase tracking-widest italic">Est. 2024</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="py-24 px-6 max-w-6xl mx-auto">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold mb-4">Keunggulan Sistem Kami</h2>
        <p class="text-zinc-500">Nilai-nilai yang kami tanamkan di setiap proses deteksi.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        <!-- Value 1 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-blue-500/50 transition">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Akurasi Tinggi</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Model deep learning kami dilatih dengan ribuan citra fundus terstandarisasi untuk hasil klasifikasi yang andal.
            </p>
        </div>

        <!-- Value 2 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-cyan-500/50 transition">
                <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Analisis Cepat</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Hasil prediksi diperoleh dalam hitungan detik setelah citra fundus diunggah ke sistem.
            </p>
        </div>

        <!-- Value 3 -->
        <div class="glass-card p-8 rounded-[2.5rem] hover:translate-y-[-8px] transition duration-300 group">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center mb-6 group-hover:border-emerald-500/50 transition">
                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-4 text-white">Mudah Digunakan</h3>
            <p class="text-zinc-500 text-sm leading-relaxed">
                Antarmuka yang sederhana memungkinkan siapa saja mengunggah gambar dan mendapatkan hasil tanpa keahlian teknis.
            </p>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 px-6 max-w-4xl mx-auto text-center">
    <div class="glass-card p-12 rounded-[3rem] bg-gradient-to-b from-blue-600/10 to-transparent border-blue-500/20">
        <h2 class="text-4xl font-bold mb-6 italic text-white underline decoration-blue-500/30 underline-offset-8">Siap memeriksa kesehatan mata Anda?</h2>
        <p class="text-zinc-400 mb-10 max-w-lg mx-auto">
            Unggah citra fundus mata Anda sekarang dan dapatkan hasil analisis glaukoma secara instan.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="px-10 py-5 bg-white text-zinc-950 rounded-2xl font-bold hover:scale-105 transition shadow-xl shadow-white/5">
                Mulai Deteksi
            </a>
            <a href="{{ route('home') }}" class="px-10 py-5 glass-card rounded-2xl font-bold hover:bg-zinc-800 transition">
                Kembali ke Home
            </a>
        </div>
    </div>
</section>
@endsection