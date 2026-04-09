@extends('layouts.app')
@section('title', 'Konsultasi & Kontak')

@section('content')
<section class="pt-40 pb-20 px-6 max-w-4xl mx-auto">
    <div class="text-center mb-16">
        <h1 class="text-5xl font-bold mb-4">Ada pertanyaan seputar glaukoma?</h1>
        <p class="text-zinc-500 italic">Tinggalkan pesan, kami akan merespon dalam waktu kurang dari 24 jam.</p>
    </div>

    <div class="glass-card p-8 md:p-12 rounded-[2.5rem] shadow-2xl">
        <form action="#" class="space-y-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-zinc-600 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" placeholder="John Doe" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-zinc-600 uppercase tracking-widest ml-1">Alamat Email</label>
                    <input type="email" placeholder="john@example.com" class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all text-sm">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-zinc-600 uppercase tracking-widest ml-1">Subjek</label>
                <input type="text" placeholder="Misal: Hasil deteksi saya, Cara penggunaan, dll." class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all text-sm">
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-zinc-600 uppercase tracking-widest ml-1">Pesan Anda</label>
                <textarea rows="6" placeholder="Ceritakan pertanyaan atau kendala Anda terkait deteksi glaukoma..." class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all text-sm"></textarea>
            </div>

            <button class="w-full bg-white text-zinc-950 py-5 rounded-2xl font-bold text-lg hover:bg-blue-50 transition active:scale-[0.98] shadow-lg shadow-white/5">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>
@endsection