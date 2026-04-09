@extends('layouts.admin')

@section('title', 'Analisis AI')
@section('page_title', 'Diagnosis Cerdas EfficientNetB0')

@section('content')
<div class="grid lg:grid-cols-3 gap-8" x-data="{ 
    loading: false, 
    showResult: false, 
    photoPreview: null,
    patientName: '',
    
    runAnalysis() {
        if(!this.photoPreview) {
            alert('Silakan pilih foto retina terlebih dahulu.');
            return;
        }
        this.loading = true;
        this.showResult = false;
        
        // Simulasi proses AI selama 2.5 detik
        setTimeout(() => {
            this.loading = false;
            this.showResult = true;
        }, 2500);
    }
}">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2 text-sm uppercase tracking-wider">
                <i class="fas fa-file-medical text-blue-700"></i> Data Pemeriksaan
            </h3>
            
            <div class="space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap Pasien</label>
                    <input type="text" x-model="patientName" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all" 
                        placeholder="Masukkan nama pasien...">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Citra Fundus Retina</label>
                    <div class="relative group border-2 border-dashed border-slate-200 rounded-2xl p-4 text-center hover:border-blue-600 hover:bg-blue-50/30 transition-all cursor-pointer min-h-[200px] flex flex-col items-center justify-center overflow-hidden">
                        
                        <input type="file" class="absolute inset-0 opacity-0 cursor-pointer z-20" 
                            @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                            ">

                        <template x-if="!photoPreview">
                            <div class="py-4">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-100 transition-colors">
                                    <i class="fas fa-camera text-slate-400 group-hover:text-blue-600 text-xl"></i>
                                </div>
                                <p class="text-xs text-slate-500 font-semibold">Klik untuk Pilih Gambar</p>
                                <p class="text-[10px] text-slate-400 mt-1 uppercase">Format: JPG, PNG</p>
                            </div>
                        </template>

                        <template x-if="photoPreview">
                            <div class="relative w-full animate-in zoom-in duration-300">
                                <img :src="photoPreview" class="rounded-xl object-cover w-full h-44 shadow-sm border border-slate-200">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-xl">
                                    <span class="text-white text-[10px] font-bold uppercase tracking-widest bg-blue-600 px-3 py-1 rounded-full">Ganti Foto</span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <button @click="runAnalysis()" 
                    class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center justify-center gap-3 uppercase text-xs tracking-widest active:scale-95">
                    <span x-show="!loading"><i class="fas fa-brain"></i> Jalankan Analisis AI</span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sistem Memproses...
                    </span>
                </button>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        
        <div x-show="!loading && !showResult" class="bg-white rounded-2xl border border-slate-200 shadow-sm min-h-[500px] flex flex-col items-center justify-center p-12 text-center border-dashed">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-microscope text-3xl text-slate-300"></i>
            </div>
            <h4 class="text-lg font-bold text-slate-800 mb-2">Siap Melakukan Diagnosa</h4>
            <p class="text-sm text-slate-500 max-w-xs italic">Hasil analisis citra fundus akan ditampilkan di sini secara real-time setelah diproses oleh model EfficientNetB0.</p>
        </div>

        <div x-show="loading" class="bg-white rounded-2xl border border-slate-200 shadow-sm min-h-[500px] flex flex-col items-center justify-center p-12 text-center">
            <div class="relative w-28 h-28 mb-8 flex items-center justify-center">
                <div class="absolute inset-0 rounded-full border-[6px] border-slate-100"></div>
                <div class="absolute inset-0 rounded-full border-[6px] border-blue-600 border-t-transparent animate-spin"></div>
                <i class="fas fa-eye text-blue-600 text-3xl animate-pulse"></i>
            </div>
            <h4 class="text-xl font-black text-slate-800 mb-2 tracking-tighter uppercase">AI In Progress...</h4>
            <p class="text-xs text-slate-400 font-mono tracking-widest uppercase">Mengekstrak Fitur Retina & Grad-CAM Visualization</p>
        </div>

        <div x-show="showResult" class="animate-in slide-in-from-bottom duration-500">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">HASIL ANALISIS: <span x-text="patientName || 'ANONIM'"></span></h3>
                        <p class="text-[10px] text-slate-400 font-mono">Timestamp: 2026-04-08 22:15:36</p>
                    </div>
                    <span class="px-4 py-1.5 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase border border-red-200">GLAUCOMA DETECTED</span>
                </div>
                
                <div class="p-8 grid md:grid-cols-2 gap-10">
                    <div class="space-y-4">
                        <div class="relative rounded-2xl overflow-hidden border-4 border-slate-50 shadow-inner group">
                            <div class="absolute top-3 left-3 z-10 bg-black/60 text-white text-[9px] px-2 py-1 rounded font-bold uppercase">Heatmap Visualization</div>
                            <img :src="photoPreview" class="w-full aspect-square object-cover">
                            <div class="absolute inset-0 bg-gradient-to-tr from-red-600/40 via-yellow-500/20 to-transparent mix-blend-overlay"></div>
                            <div class="absolute bottom-4 right-4 bg-white/90 p-2 rounded-lg text-[9px] font-bold text-red-700 border border-red-100">Area Indikasi Rusak</div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between">
                        <div class="space-y-6">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Confidence Score</p>
                                <div class="flex items-end gap-2">
                                    <h2 class="text-6xl font-black text-blue-800 font-mono italic">98.42<span class="text-2xl">%</span></h2>
                                    <i class="fas fa-chevron-up text-emerald-500 mb-2 text-xl"></i>
                                </div>
                            </div>

                            <div class="p-5 bg-red-50 rounded-2xl border border-red-100 relative">
                                <div class="absolute -top-3 left-4 bg-red-600 text-white text-[9px] font-bold px-2 py-0.5 rounded">CATATAN AI</div>
                                <p class="text-xs text-red-900 leading-relaxed font-medium mt-1">
                                    Sistem mendeteksi adanya penipisan yang signifikan pada lapisan Neuroretinal Rim (NRR). Confidence score sangat tinggi, disarankan pemeriksaan lanjutan OCT dan Perimetri segera.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <button class="py-4 bg-slate-900 text-white rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-black transition flex items-center justify-center gap-2">
                                <i class="fas fa-print"></i> Cetak Laporan
                            </button>
                            <button class="py-4 bg-emerald-600 text-white rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-emerald-700 transition flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i> Kirim Pasien
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection