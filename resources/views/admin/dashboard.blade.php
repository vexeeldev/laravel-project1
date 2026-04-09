@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Sistem')

@section('content')
<div class="space-y-8">
    <div class="bg-blue-700 p-8 rounded-2xl text-white shadow-lg shadow-blue-200 relative overflow-hidden">
        <div class="relative z-10">
            <h4 class="text-2xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h4>
            <p class="text-blue-100 text-sm max-w-md">Sistem AI GlaucoScan siap digunakan untuk membantu diagnosis hari ini. Pantau statistik dan lakukan analisis secara real-time.</p>
        </div>
        <i class="fas fa-microscope absolute right-8 top-1/2 -translate-y-1/2 text-8xl text-blue-600/30"></i>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pasien</p>
                <h3 class="text-2xl font-bold text-slate-800">1,284</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-user-md"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tenaga Medis</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ \App\Models\Doctor::count() }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-file-medical"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Scan</p>
                <h3 class="text-2xl font-bold text-slate-800">842</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-brain"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Akurasi AI</p>
                <h3 class="text-2xl font-bold text-slate-800">98.2%</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <h5 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bolt text-blue-600"></i> Akses Cepat
            </h5>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.analysis') }}" class="p-4 border border-slate-100 rounded-xl hover:bg-blue-50 hover:border-blue-200 transition group text-center">
                    <i class="fas fa-plus-circle text-blue-600 mb-2 block text-lg"></i>
                    <span class="text-xs font-bold text-slate-600 group-hover:text-blue-700 uppercase tracking-tighter">Analisis Baru</span>
                </a>
                <a href="{{ route('admin.doctors') }}" class="p-4 border border-slate-100 rounded-xl hover:bg-blue-50 hover:border-blue-200 transition group text-center">
                    <i class="fas fa-user-plus text-blue-600 mb-2 block text-lg"></i>
                    <span class="text-xs font-bold text-slate-600 group-hover:text-blue-700 uppercase tracking-tighter">Tambah Dokter</span>
                </a>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex flex-col justify-center items-center text-center">
             <i class="fas fa-shield-alt text-slate-200 text-5xl mb-4"></i>
             <p class="text-xs text-slate-400 italic">Sistem dalam pemantauan keamanan aktif.</p>
        </div>
    </div>
</div>
@endsection