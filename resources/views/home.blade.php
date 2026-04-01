@extends('layouts.app')
@section('title', 'Modern Portfolio')

@section('content')
<!-- Hero Section -->
<section class="pt-40 pb-20 px-6 text-center">
    <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6 leading-tight">
        Digital Experiences <br> 
        <span class="text-zinc-500">Beyond Boundaries.</span>
    </h1>
    <p class="max-w-xl mx-auto text-zinc-400 text-lg mb-10 leading-relaxed">
        Kami membangun sistem masa depan dengan Laravel, Go, dan MERN. Menyatukan estetika desain dengan performa kode tingkat tinggi.
    </p>
    <div class="flex justify-center gap-4">
        <button class="bg-white text-zinc-950 px-8 py-4 rounded-2xl font-bold hover:scale-105 transition">Explore Work</button>
        <button class="glass-card px-8 py-4 rounded-2xl font-bold hover:bg-zinc-800 transition">Our Tech Stack</button>
    </div>
</section>

<!-- Profil Team Section (Multiple Profile) -->
<section class="py-24 px-6 max-w-6xl mx-auto">
    <div class="mb-12">
        <h2 class="text-3xl font-bold mb-2 italic">Meet The Makers</h2>
        <p class="text-zinc-500 italic text-sm underline decoration-blue-500 underline-offset-4">The minds behind AmbisHub & Lavirix</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Profile 1 -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-blue-500/50 transition-all group">
            <img src="https://ui-avatars.com/api/?name=Malakul+Kabir&background=0ea5e9&color=fff" class="w-16 h-16 rounded-2xl mb-6 group-hover:rotate-6 transition" alt="Kabir">
            <h3 class="text-xl font-bold">Malakul Kabir</h3>
            <p class="text-blue-400 text-xs mb-4 font-mono">Fullstack Developer</p>
            <p class="text-zinc-500 text-sm leading-relaxed mb-6">Mahasiswa PENS yang fokus pada pengembangan sistem terdistribusi dan keamanan siber.</p>
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
            </div>
        </div>

        <!-- Profile 2 -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-cyan-500/50 transition-all group">
            <img src="https://ui-avatars.com/api/?name=Digital+AI&background=10b981&color=fff" class="w-16 h-16 rounded-2xl mb-6 group-hover:rotate-6 transition" alt="AI">
            <h3 class="text-xl font-bold">Lavirix Core AI</h3>
            <p class="text-green-400 text-xs mb-4 font-mono">Automated Intelligence</p>
            <p class="text-zinc-500 text-sm leading-relaxed mb-6">Modul kecerdasan buatan yang mengoptimalkan alur kerja di seluruh ekosistem AmbisHub.</p>
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
                <div class="w-8 h-8 rounded-full bg-zinc-800"></div>
            </div>
        </div>

        <!-- Profile 3 (Placeholder for Partner/Collaborator) -->
        <div class="glass-card p-6 rounded-[2rem] hover:border-zinc-500/50 transition-all border-dashed border-2 flex flex-col items-center justify-center text-center opacity-60">
            <div class="w-12 h-12 rounded-full border border-zinc-700 flex items-center justify-center mb-4 text-2xl">+</div>
            <p class="font-bold text-sm">Your Name Here</p>
            <p class="text-xs text-zinc-500">Looking for collaborators</p>
        </div>
    </div>
</section>

<!-- Section Services (Scrollable Extra) -->
<section class="py-24 bg-zinc-900/30">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-6">Fokus pada <span class="text-blue-500 italic underline">skalabilitas</span>.</h2>
                <p class="text-zinc-400 mb-8">Setiap baris kode yang kami tulis dirancang untuk menangani ribuan pengguna secara bersamaan tanpa mengorbankan kecepatan.</p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Mikroarsitektur modern</li>
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Integrasi API Cloud</li>
                    <li class="flex items-center gap-3 text-sm"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Enkripsi data End-to-End</li>
                </ul>
            </div>
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-600 blur opacity-25 rounded-[2rem]"></div>
                <div class="relative glass-card aspect-video rounded-[2rem] flex items-center justify-center font-mono text-xs text-blue-500">
                    // code_snippet_here.go <br>
                    func main() { fmt.Println("Lavirix Active") }
                </div>
            </div>
        </div>
    </div>
</section>
@endsection