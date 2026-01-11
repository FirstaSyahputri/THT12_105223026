<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        // 1. Validasi Data
        $request->validate([
            'content' => 'required|string',
        ]);

        // 2. Ciptakan Komentar Baru
        $comment = new Comment();
        $comment->user_id = Auth::id(); // User yang sedang login
        $comment->ticket_id = $ticket->id; // Ticket yang sedang ditanggapi
        $comment->content = $request->content;
        $comment->save();

        // 3. Redirect kembali ke halaman detail laporan
        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Tanggapan berhasil dikirim.');
    }
}