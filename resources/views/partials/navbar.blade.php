<div class="fixed top-6 left-0 w-full z-50 flex justify-center px-4">
    <nav class="glass-card px-6 py-3 rounded-full flex items-center gap-8 shadow-2xl">
        <a href="{{ route('home') }}" class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
            GlaucoScan.
        </a>
        
        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">Home</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">Tentang</a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">Profil</a>
            <a href="{{ route('fitur') }}" class="{{ request()->routeIs('fitur') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">Fitur</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">Kontak</a>
        </div>

        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-500 text-white text-xs px-5 py-2.5 rounded-full font-bold transition shadow-lg shadow-blue-900/20">
            Mulai Deteksi
        </a>
    </nav>
</div>