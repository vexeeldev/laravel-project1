<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Medis - GlaucoScan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        /* Animasi loading sederhana saat tombol ditekan */
        .btn-loading { pointer-events: none; opacity: 0.7; }
    </style>
</head>
<body class="bg-slate-100 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-12">
        
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="w-12 h-12 bg-blue-700 rounded-lg flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-hospital-user text-2xl"></i>
                </div>
                <div class="text-left leading-tight">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight uppercase">GlaucoScan</h1>
                    <p class="text-xs font-semibold text-blue-700 tracking-[0.2em] uppercase">Medical Intelligence</p>
                </div>
            </div>
            <div class="h-1 w-20 bg-blue-700 mx-auto rounded-full"></div>
        </div>

        <div class="max-w-md w-full bg-white shadow-xl rounded-xl border border-slate-200 overflow-hidden">
            <div class="bg-blue-50 border-b border-blue-100 px-6 py-4 flex items-center gap-3">
                <i class="fas fa-info-circle text-blue-600"></i>
                <p class="text-[11px] text-blue-800 leading-tight font-medium">
                    Akses terbatas untuk Tenaga Medis dan Administrator Sistem. Silakan gunakan kredensial resmi.
                </p>
            </div>

            <div class="p-8">
                <h3 class="text-xl font-bold text-slate-800 mb-6">Autentikasi Pengguna</h3>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <i class="fas fa-exclamation-circle text-sm"></i>
                            <p class="text-xs font-bold uppercase tracking-wider">Gagal Verifikasi</p>
                        </div>
                        <p class="text-[11px] leading-relaxed">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf <div class="mb-5">
                        <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">ID Pegawai / Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-id-card"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition text-slate-800 placeholder:text-slate-400 text-sm"
                                placeholder="nama.dokter@instansi.id">
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="flex justify-between mb-2">
                            <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Kata Sandi</label>
                            <a href="#" class="text-[11px] text-blue-700 font-bold hover:underline">Lupa password?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" required 
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition text-slate-800 text-sm"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3.5 px-4 rounded shadow-md transition-all duration-200 uppercase tracking-widest text-xs flex items-center justify-center gap-2 active:scale-[0.98]">
                        <i class="fas fa-shield-alt"></i> Verifikasi & Masuk
                    </button>
                </form>
            </div>

            <div class="bg-slate-50 px-8 py-4 border-t border-slate-200">
                <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-blue-700 flex items-center justify-center gap-2 transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama Pasien
                </a>
            </div>
        </div>

        <div class="mt-8 text-center">
            <p class="text-slate-400 text-[10px] uppercase tracking-widest">
                &copy; {{ date('Y') }} GlaucoScan - Sistem Diagnostik Glaukoma Berbasis AI
            </p>
            <p class="text-slate-400 text-[10px] mt-1 italic">
                Sistem Terenkripsi End-to-End
            </p>
        </div>
    </div>

    <script>
        // Animasi loading saat klik masuk biar user ga spam klik
        const form = document.querySelector('form');
        const btn = document.querySelector('button[type="submit"]');
        form.addEventListener('submit', () => {
            btn.classList.add('btn-loading');
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';
        });
    </script>
</body>
</html>