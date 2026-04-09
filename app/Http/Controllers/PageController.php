<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    public function profile() {
        return view('profile');
    }

    public function contact() {
        return view('contact');
    }

    public function fitur() {
        return view('fitur');
    }

    public function loginAdmin()
    {
        // Pastikan nama file di resources/views adalah admin/login.blade.php
        return view('admin.login');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Menampilkan Halaman Input Analisis AI (Upload Foto Retina)
     */
    public function showAnalysis()
    {
        return view('admin.analysis');
    }

    /**
     * Menampilkan Halaman Riwayat Hasil Analisis (Tabel Hasil)
     */
    public function showResults()
    {
        return view('admin.results');
    }

    /**
     * Menampilkan Halaman Manajemen Dokter (Tabel CRUD Dokter)
     */
    public function showDoctors()
    {
        return view('admin.doctors');
    }
}