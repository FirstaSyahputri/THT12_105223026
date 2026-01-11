<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class TicketController extends Controller
{
public function create()
{
    $categories = Category::all();
    return view('tickets.create', compact('categories'));
}

public function store(Request $request)
{
    // 1. Validasi Foto & Data
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'location' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        // Validasi Bukti Foto
        'photo' => 'nullable|image|mimes:jpg,png|max:2048', // maks 2MB (2048KB)
    ]);

    $imagePath = null;

    // 2. Proses File Upload
   if ($request->hasFile('photo')) {
            // Simpan foto di folder 'public/photos'
            $imagePath = $request->file('photo')->store('public/photos');
            // Ambil path yang bisa diakses publik
            $imagePath = str_replace('public/', '', $imagePath);
        }

    // 3. Simpan Tiket
    Ticket::create([
            'user_id' => Auth::id(), // ID pengguna yang sedang login
            'category_id' => $request->category_id,
            'title' => $request->title,
            'details' => $request->details,
            'location' => $request->location,
            'photo_path' => $imagePath, // Menggunakan photo_path sesuai migration
            'status' => 'Pending', // Status awal
        ]);

        // 4. Redirect ke halaman daftar laporan setelah sukses
        return redirect()->route('mahasiswa.laporan')->with('success', 'Laporan berhasil diajukan!');
    }

public function index()
{
    $user = auth()->user();

    if ($user->is_admin) {
        // Admin: Bisa melihat semua tiket
        $tickets = Ticket::with('user', 'category')->latest()->get();
    } else {
        // User Biasa: Hanya bisa melihat tiketnya sendiri
        $tickets = Ticket::where('user_id', $user->id)
                         ->with('user', 'category')
                         ->latest()
                         ->get();
    }

    return view('tickets.index', compact('tickets'));
}

public function updateStatus(Request $request, Ticket $ticket)
{
    $request->validate([
        'status' => 'required|in:Pending,In Progress,Resolved',
    ]);

    $ticket->update(['status' => $request->status]);

    return back()->with('success', 'Status tiket berhasil diubah menjadi ' . $request->status);
}

public function show(Ticket $ticket)
    {
        // Method ini akan secara otomatis mencari tiket berdasarkan ID dari URL
        // karena menggunakan Route Model Binding (Ticket $ticket).
        
        // Ambil data tiket, termasuk kategori dan komentar (jika sudah ada relasi komentar)
        $ticket->load('category'); 

        return view('tickets.show', compact('ticket'));
    }

}
