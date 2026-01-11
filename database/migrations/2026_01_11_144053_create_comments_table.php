<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('comments', function (Blueprint $table) {
        $table->id();
        // Relasi ke tickets
        $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
        // Relasi ke users (Mahasiswa/Admin yang berkomentar)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->text('message');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
