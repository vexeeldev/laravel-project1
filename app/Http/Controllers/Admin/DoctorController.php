<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->get();
        return view('admin.doctors', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'required|unique:doctors,nip',
            'specialization' => 'required|string',
            'schedule' => 'required|string',
        ]);
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password123'), 
                'role' => 'dokter',
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'specialization' => $request->specialization,
                'schedule' => $request->schedule,
                'status' => 'Aktif',
            ]);
        });

        return redirect()->back()->with('success', 'Dokter berhasil ditambahkan!');
    }
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        
        User::destroy($doctor->user_id);

        return redirect()->back()->with('success', 'Dokter berhasil dihapus!');
    }
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $user = $doctor->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nip' => 'required|unique:doctors,nip,' . $doctor->id,
            'specialization' => 'required',
            'schedule' => 'required',
        ]);

        DB::transaction(function () use ($request, $user, $doctor) {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $doctor->update([
                'nip' => $request->nip,
                'specialization' => $request->specialization,
                'schedule' => $request->schedule,
            ]);
        });

        return redirect()->back()->with('success', 'Data dokter berhasil diperbarui!');
    }
}