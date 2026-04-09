@extends('layouts.app')

@section('title', 'Fitur Cerdas GlaucoScan')

@section('content')
<div class="bg-black text-zinc-100 min-h-screen">
    
    <section class="pt-40 pb-20 px-6 max-w-6xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-zinc-900 border border-zinc-800 rounded-full mb-8">
            <span class="text-[10px] font-bold text-blue-400 uppercase tracking-[0.2em]">Our Capabilities</span>
        </div>
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-8">
            Solusi <span class="text-blue-500">End-to-End</span> <br>
            <span class="text-zinc-500 italic">Deteksi Glaukoma.</span>
        </h1>
        <p class="max-w-2xl mx-auto text-zinc-400 text-lg leading-relaxed">
            Ekosistem medis berbasis AI yang menggabungkan presisi laboratorium dengan kenyamanan akses bagi pasien.
        </p>
    </section>

    <section class="py-20 px-6 max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 flex items-center justify-center mb-6 border border-blue-500/20">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                </div>
                <h2 class="text-4xl font-bold mb-6 text-white leading-tight">AI-Powered <br><span class="text-blue-500">Precision Diagnosis</span></h2>
                <div class="space-y-6">
                    <div class="p-6 bg-zinc-900/50 rounded-[2rem] border border-zinc-800 hover:border-blue-500/30 transition">
                        <h4 class="font-bold text-white mb-2">Deteksi Instan (>95% Akurasi)</h4>
                        <p class="text-sm text-zinc-400">Analisis foto fundus retina menggunakan model CNN EfficientNetB0 untuk hasil yang cepat dan akurat.</p>
                    </div>
                    <div class="p-6 bg-zinc-900/50 rounded-[2rem] border border-zinc-800 hover:border-blue-500/30 transition">
                        <h4 class="font-bold text-white mb-2">Transparansi Grad-CAM</h4>
                        <p class="text-sm text-zinc-400">Visualisasi area indikasi glaukoma secara presisi, membantu dokter memvalidasi diagnosis secara visual.</p>
                    </div>
                </div>
            </div>
            <div class="relative group">
                <div class="absolute -inset-4 bg-blue-500 rounded-[3rem] blur opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative aspect-square rounded-[3rem] bg-zinc-900 border border-zinc-800 overflow-hidden flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-48 h-48 rounded-full border-4 border-dashed border-blue-500/30 flex items-center justify-center animate-spin-slow">
                             <div class="w-32 h-32 rounded-full bg-blue-500/20 blur-xl"></div>
                        </div>
                        <p class="mt-8 text-xs font-mono text-zinc-500 tracking-widest uppercase">Scanning Retina...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6 max-w-6xl mx-auto">
        <div class="bg-zinc-900/30 border border-zinc-800 rounded-[3.5rem] p-8 md:p-16">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold mb-4 italic text-white">Seamless Clinical Workflow</h2>
                <p class="text-zinc-500">Otomatisasi proses dari lab hingga ke tangan pasien.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-8 rounded-[2.5rem] bg-zinc-900 border border-zinc-800">
                    <div class="flex items-center gap-4 mb-4 font-bold text-white">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                        Digital Lab Integration
                    </div>
                    <p class="text-zinc-400 text-sm leading-relaxed">
                        Proses otomatis dari unggah foto retina di Web Lab hingga hasil keluar secara real-time tanpa hambatan administratif.
                    </p>
                </div>
                <div class="p-8 rounded-[2.5rem] bg-zinc-900 border border-zinc-800">
                    <div class="flex items-center gap-4 mb-4 font-bold text-white">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        Laporan Otomatis (PDF)
                    </div>
                    <p class="text-zinc-400 text-sm leading-relaxed">
                        Generate hasil pemeriksaan dalam format PDF yang siap unduh dan dibagikan kepada pasien dalam satu klik saja.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6 max-w-6xl mx-auto">
        <div class="text-center mb-16">
            <div class="inline-block px-4 py-1 bg-zinc-900 border border-zinc-800 rounded-full text-[10px] font-black uppercase tracking-widest mb-4 text-zinc-500">
                Mobile Experience
            </div>
            <h2 class="text-4xl font-bold text-white">Patient-Centric Experience</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="group p-1 bg-gradient-to-b from-zinc-800 to-transparent rounded-[3rem]">
                <div class="bg-black p-10 rounded-[2.9rem] h-full border border-zinc-800 group-hover:border-blue-500/50 transition">
                    <i class="fas fa-mobile-alt text-3xl text-blue-500 mb-6 block"></i>
                    <h3 class="text-2xl font-bold mb-4 text-white">One-Stop Mobile App</h3>
                    <p class="text-zinc-500 leading-relaxed">
                        Pasien bisa melakukan booking, pembayaran, hingga memantau riwayat kesehatan dan <span class="text-blue-400 font-mono">confidence score</span> hasil tes langsung dari ponsel.
                    </p>
                </div>
            </div>

            <div class="group p-1 bg-gradient-to-b from-zinc-800 to-transparent rounded-[3rem]">
                <div class="bg-black p-10 rounded-[2.9rem] h-full border border-zinc-800 group-hover:border-emerald-500/50 transition">
                    <i class="fas fa-bell text-3xl text-emerald-500 mb-6 block"></i>
                    <h3 class="text-2xl font-bold mb-4 text-white">Real-Time Notifications</h3>
                    <p class="text-zinc-500 leading-relaxed">
                        Notifikasi instan untuk konfirmasi jadwal dokter dan pembaruan hasil analisis laboratorium, memastikan pasien tidak tertinggal informasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 max-w-4xl mx-auto text-center">
        <div class="relative p-12 rounded-[3.5rem] bg-gradient-to-tr from-blue-600/20 to-transparent border border-blue-500/20 overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl font-bold mb-6 text-white italic">Alur kerja digital yang lebih cerdas.</h2>
                <p class="text-zinc-400 mb-10 max-w-lg mx-auto text-lg">
                    Daftarkan fasilitas kesehatan Anda sekarang dan mulai gunakan teknologi GlaucoScan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#" class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-500 transition shadow-lg shadow-blue-600/20">
                        Coba Demo Sistem
                    </a>
                    <a href="#" class="px-8 py-4 bg-zinc-900 text-white rounded-2xl font-bold border border-zinc-800 hover:bg-zinc-800 transition">
                        Pelajari Dokumen
                    </a>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 blur-[80px] -z-0"></div>
        </div>
    </section>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 8s linear infinite;
    }
</style>
@endsection