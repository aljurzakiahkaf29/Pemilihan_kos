<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PERHATIKAN: Nama tabel disini harus 'kos'
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kos');
            $table->double('harga');
            $table->double('jarak');
            $table->integer('fasilitas'); 
            $table->integer('keamanan');  
            $table->integer('kebersihan'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};