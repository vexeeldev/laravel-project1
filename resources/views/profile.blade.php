@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<!-- Hero Profile Section -->
<section class="pt-40 pb-20 px-6 max-w-6xl mx-auto">
    <div class="glass-card p-10 md:p-16 rounded-[3rem] overflow-hidden relative border-blue-500/20">
        <!-- Background Glow -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-600/20 blur-[120px] rounded-full"></div>
        
        <div class="flex flex-col md:flex-row items-center gap-12 relative z-10">
            <!-- Avatar dengan Ring Glow -->
            <div class="relative">
                <div class="absolute -inset-1.5 bg-gradient-to-tr from-blue-600 to-cyan-400 rounded-[2.5rem] blur opacity-75"></div>
                
                <!-- GANTI src DI BAWAH INI DENGAN NAMA FILE KAMU -->
                <img src="{{ asset('images/profile-saya.jpeg') }}" 
                     class="relative w-48 h-48 rounded-[2.5rem] object-cover bg-zinc-900 border-4 border-zinc-950 shadow-2xl" 
                     onerror="this.src='https://ui-avatars.com/api/?name=Malakul+Kabir&background=18181b&color=38bdf8&size=512'"
                     alt="Malakul Kabir">
            </div>

            <div class="text-center md:text-left space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    <span class="text-[10px] font-bold text-blue-400 uppercase tracking-widest">Active for Collaboration</span>
                </div>
                <h1 class="text-5xl font-bold tracking-tight">Malakul <span class="text-blue-500">Kabir</span></h1>
                <p class="text-zinc-400 text-lg max-w-lg">Fullstack Developer & Cyber Security Enthusiast. Saat ini sedang menempuh pendidikan di PENS PSDKU Lamongan.</p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-4">
                    <div class="text-center px-6 py-3 bg-zinc-900/50 rounded-2xl border border-zinc-800">
                        <p class="text-2xl font-bold text-white">12+</p>
                        <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Projects</p>
                    </div>
                    <div class="text-center px-6 py-3 bg-zinc-900/50 rounded-2xl border border-zinc-800">
                        <p class="text-2xl font-bold text-white">2+</p>
                        <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Years Exp</p>
                    </div>
                    <div class="text-center px-6 py-3 bg-zinc-900/50 rounded-2xl border border-zinc-800">
                        <p class="text-2xl font-bold text-white">500+</p>
                        <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Commits</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Info Section -->
<section class="py-20 px-6 max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
    
    <!-- Left: Timeline & Experience -->
    <div class="md:col-span-2 space-y-8">
        <div class="glass-card p-8 rounded-[2rem]">
            <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Experience Journey
            </h2>
            
            <div class="space-y-10 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-zinc-800 before:to-transparent">
                <!-- Event 1 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border border-zinc-800 bg-zinc-950 group-hover:border-blue-500 transition shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-xl z-10">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[45%] glass-card p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-bold text-white">Founder @ Lavirix</div>
                            <time class="font-mono text-[10px] text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded">2024 - Present</time>
                        </div>
                        <div class="text-zinc-500 text-sm">Membangun agensi kreatif digital yang fokus pada solusi Fullstack Development.</div>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border border-zinc-800 bg-zinc-950 group-hover:border-blue-500 transition shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-xl z-10">
                        <div class="w-2 h-2 rounded-full bg-zinc-600"></div>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[45%] glass-card p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-1">
                            <div class="font-bold text-white">Dev @ AmbisHub</div>
                            <time class="font-mono text-[10px] text-zinc-500">2023</time>
                        </div>
                        <div class="text-zinc-500 text-sm">Mengembangkan suite alat produktivitas untuk pelajar di Indonesia.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Skills & Tech -->
    <div class="space-y-8">
        <div class="glass-card p-8 rounded-[2rem]">
            <h2 class="text-xl font-bold mb-6 italic">Tech Stack</h2>
            <div class="space-y-4">
                <!-- Skill 1 -->
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold uppercase tracking-wider text-zinc-500">
                        <span>Backend (Go/Laravel)</span>
                        <span>90%</span>
                    </div>
                    <div class="w-full bg-zinc-900 rounded-full h-1.5 border border-zinc-800">
                        <div class="bg-blue-600 h-full rounded-full shadow-[0_0_10px_rgba(37,99,235,0.5)]" style="width: 90%"></div>
                    </div>
                </div>
                <!-- Skill 2 -->
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold uppercase tracking-wider text-zinc-500">
                        <span>Frontend (React/Tailwind)</span>
                        <span>85%</span>
                    </div>
                    <div class="w-full bg-zinc-900 rounded-full h-1.5 border border-zinc-800">
                        <div class="bg-cyan-500 h-full rounded-full shadow-[0_0_10px_rgba(6,182,212,0.5)]" style="width: 85%"></div>
                    </div>
                </div>
                <!-- Skill 3 -->
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold uppercase tracking-wider text-zinc-500">
                        <span>Cyber Security</span>
                        <span>70%</span>
                    </div>
                    <div class="w-full bg-zinc-900 rounded-full h-1.5 border border-zinc-800">
                        <div class="bg-emerald-500 h-full rounded-full shadow-[0_0_10px_rgba(16,185,129,0.5)]" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card p-8 rounded-[2rem] bg-gradient-to-br from-blue-600/10 to-transparent">
            <h2 class="text-xl font-bold mb-4 italic italic">Education</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm font-bold">PENS PSDKU Lamongan</p>
                    <p class="text-xs text-zinc-500">D3 Teknik Informatika</p>
                    <p class="text-[10px] text-blue-400 font-mono mt-1">2024 - Present</p>
                </div>
            </div>
        </div>
    </div>

</section>

@endsection