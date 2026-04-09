<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - GlaucoScan Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex">

    <aside class="w-64 min-h-screen bg-white border-r border-slate-200 flex flex-col fixed shadow-sm">
        <div class="p-6 border-b border-slate-100 flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-700 rounded flex items-center justify-center text-white text-xs font-bold">GS</div>
            <span class="font-bold text-slate-800 tracking-tight uppercase">GLAUCOSCAN</span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600' }} rounded-lg text-sm transition">
                <i class="fas fa-columns w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.analysis') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.analysis') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600' }} rounded-lg text-sm transition">
                <i class="fas fa-microscope w-5"></i> Analisis AI
            </a>
            <a href="{{ route('admin.results') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.results') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600' }} rounded-lg text-sm transition">
                <i class="fas fa-notes-medical w-5"></i> Riwayat Pasien
            </a>
            <a href="{{ route('admin.doctors') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.doctors') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600' }} rounded-lg text-sm transition">
                <i class="fas fa-user-md w-5"></i> Manajemen Dokter
            </a>
        </nav>
        <div class="p-4 border-t border-slate-100">
             <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg text-xs font-bold transition">
                    <i class="fas fa-sign-out-alt"></i> Keluar Sistem
                </button>
             </form>
        </div>
    </aside>

    <main class="ml-64 flex-1">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 sticky top-0 z-10">
            <h2 class="font-semibold text-slate-800 uppercase text-sm tracking-wider">@yield('page_title')</h2>
            <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                <span>{{ now()->format('d M Y') }}</span>
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">K</div>
            </div>
        </header>

        <div class="p-8">
            @yield('content')
        </div>
    </main>
</body>
</html>