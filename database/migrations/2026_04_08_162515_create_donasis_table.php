<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe_donasi', ['uang', 'barang'])->default('uang');
            $table->string('nama_donatur');
            $table->string('email')->nullable();
            $table->string('no_hp')->nullable();
            $table->decimal('jumlah', 15, 2)->default(0);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('pesan')->nullable();
            $table->string('metode_pembayaran')->default('transfer');
            $table->string('nama_barang')->nullable();
            $table->integer('jumlah_barang')->nullable();
            $table->string('satuan_barang')->nullable();
            $table->text('deskripsi_barang')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};