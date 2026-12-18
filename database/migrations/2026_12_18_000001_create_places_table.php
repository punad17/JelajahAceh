<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('kategori', 20);
            $table->string('kota', 100);
            $table->string('alamat');
            $table->unsignedInteger('harga')->default(0);
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('deskripsi');
            $table->string('foto_url', 2048)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('places'); }
};
