<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CommentController; // Pastikan ini diimpor!
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// =========================================================================
// RUTE SETELAH AUTENTIKASI (Wajib Login)
// =========================================================================
Route::middleware(['auth'])->group(function () {
    
    // RUTE UTAMA DASHBOARD
    Route::get('/dashboard', function () {
        // Tampilkan halaman dashboard default Laravel Breeze
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // RUTE PROFILE (DARI BREEZE)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ===============================================
    // RUTE LAPORAN (MAHASISWA & UMUM)
    // ===============================================

    // 1. Rute Daftar Laporan Mahasiswa (Tampilan Tabel yang kita buat)
    // Nama rute yang sebelumnya kita buat di view: 'mahasiswa.laporan'
    Route::get('/dashboard/laporan', [MahasiswaController::class, 'index'])->name('mahasiswa.laporan');
    
    // 2. Rute Form Buat Laporan Baru
    // Nama rute yang disinkronkan ke view: 'tickets.create'
    Route::get('/laporan/create', [TicketController::class, 'create'])->name('tickets.create');

    // 3. Rute Proses Penyimpanan Laporan
    Route::post('/laporan', [TicketController::class, 'store'])->name('tickets.store');

    // 4. Rute Detail Tiket
    Route::get('/laporan/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    
    // 5. Rute untuk Menambah Komentar/Tanggapan
    Route::post('/laporan/{ticket}/comments', [CommentController::class, 'store'])->name('comments.store');
    
    // ===============================================
    // RUTE KHUSUS ADMIN
    // ===============================================
    
    // Rute untuk mengubah Status Tiket (Hanya Admin yang bisa akses)
    // 'admin' harus didefinisikan sebagai middleware atau menggunakan Gates/Policies
    Route::patch('/laporan/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->middleware('admin') 
        ->name('tickets.updateStatus');
});


require __DIR__.'/auth.php';

// =========================================================================
// CATATAN KOREKSI:
// 1. Dihapus: Penggunaan '/tickets' sebagai prefix karena lebih sesuai menggunakan '/laporan' atau '/dashboard/laporan'.
// 2. Disinkronkan: Route 'laporan/create' kini menggunakan nama 'tickets.create' di name().
// 3. Dihapus: Route '/tickets' di web.php Anda sebelumnya karena fungsinya digantikan oleh '/dashboard/laporan'.
// 4. Diperbaiki: Route::patch '/tickets/{ticket}/status' dipindahkan ke dalam grup 'auth'.
// =========================================================================