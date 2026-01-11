<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller; // Jika ini duplikat, hapus baris import yang tidak perlu

class MahasiswaController extends Controller
{
    // METHOD INDEX HANYA ADA SATU KALI DI SINI
    public function index()
    {
        // Ambil laporan hanya milik user yang sedang login
        $tickets = Ticket::where('user_id', Auth::id())
                        ->with('category')
                        ->latest()
                        ->get();

        return view('mahasiswa.laporan_list', compact('tickets'));
    }

    public function create()
    {
        // Ambil semua kategori untuk ditampilkan di dropdown form
        $categories = Category::all(); 
        
        // Return view form laporan baru
        return view('mahasiswa.laporan_create', compact('categories'));
    }

    // Method store() akan kita isi nanti setelah form dibuat
    public function store()
    {
        // ... Logika menyimpan data laporan baru
    }
}