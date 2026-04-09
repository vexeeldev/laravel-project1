@extends('layouts.admin')

@section('title', 'Manajemen Dokter')
@section('page_title', 'Daftar Dokter Spesialis Mata')

@section('content')
<div x-data="{ 
    openModal: false, 
    editMode: false,
    actionUrl: '',
    formData: {
        name: '',
        email: '',
        nip: '',
        specialization: '',
        schedule: ''
    },
    resetForm() {
        this.editMode = false;
        this.actionUrl = '{{ route('admin.doctors.store') }}';
        this.formData = { name: '', email: '', nip: '', specialization: '', schedule: '' };
        this.openModal = true;
    },
    editData(dr) {
        this.editMode = true;
        this.actionUrl = '/admin/doctors/' + dr.id;
        this.formData = {
            name: dr.user.name,
            email: dr.user.email,
            nip: dr.nip,
            specialization: dr.specialization,
            schedule: dr.schedule
        };
        this.openModal = true;
    }
}">

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-bold shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-slate-800">Tenaga Medis Aktif</h3>
                <p class="text-xs text-slate-500">Total {{ $doctors->count() }} Dokter Spesialis terdaftar.</p>
            </div>
            <button @click="resetForm()" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2 transition shadow-md">
                <i class="fas fa-plus"></i> Tambah Dokter Baru
            </button>
        </div>

        <div class="p-4 bg-slate-50/50 border-b border-slate-100">
            <div class="relative max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input type="text" placeholder="Cari dokter..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <th class="px-6 py-4">Nama Dokter</th>
                        <th class="px-6 py-4">Spesialisasi</th>
                        <th class="px-6 py-4">Jadwal Praktik</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($doctors as $dr)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs border border-blue-200 uppercase">
                                    {{ substr($dr->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $dr->user->name }}</p>
                                    <p class="text-[10px] text-slate-400">NIP: {{ $dr->nip }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-medium text-slate-600">{{ $dr->specialization }}</td>
                        <td class="px-6 py-4 text-xs text-slate-700 font-semibold">{{ $dr->schedule }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-[10px] font-bold border border-emerald-100 uppercase">{{ $dr->status }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="editData({{ $dr->toJson() }})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <i class="fas fa-edit text-[10px]"></i>
                                </button>
                                
                                <form action="{{ route('admin.doctors.destroy', $dr->id) }}" method="POST" onsubmit="return confirm('Hapus dokter dan akun loginnya?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-red-600 hover:text-white transition shadow-sm">
                                        <i class="fas fa-trash text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-xs">Belum ada data dokter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openModal" class="fixed inset-0 z-[99] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200" @click.away="openModal = false">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-800" x-text="editMode ? 'Edit Data Dokter' : 'Tambah Dokter Baru'"></h3>
                <p class="text-[10px] text-slate-500" x-text="editMode ? 'Perbarui informasi tenaga medis yang dipilih.' : 'Daftarkan akun dan profil tenaga medis baru.'"></p>
            </div>
            
            <form :action="actionUrl" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="editMode">
                    @method('PUT')
                </template>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="formData.name" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Email Login</label>
                    <input type="email" name="email" x-model="formData.email" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NIP</label>
                        <input type="text" name="nip" x-model="formData.nip" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Spesialisasi</label>
                        <input type="text" name="specialization" x-model="formData.specialization" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Jadwal Praktik</label>
                    <input type="text" name="schedule" x-model="formData.schedule" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Senin - Rabu (08:00 - 12:00)">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" @click="openModal = false" class="flex-1 px-4 py-3 bg-slate-100 text-slate-500 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-blue-700 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-blue-800 transition shadow-md">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection