<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nasabah', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_buku', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('lingkungan_rt', 15);
            $table->string('no_telepon', 20)->nullable();
            $table->decimal('saldo_tabungan', 12, 2)->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('kategori_sampah', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jenis', 16)->unique();
            $table->string('nama_jenis', 80);
            $table->string('kelompok_material', 40);
            $table->decimal('harga_dasar_kg', 10, 2);
            $table->decimal('persen_potongan_sortir', 5, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('setoran_sampah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nasabah_id')->constrained('nasabah')->cascadeOnDelete();
            $table->foreignId('kategori_sampah_id')->constrained('kategori_sampah')->restrictOnDelete();
            $table->date('tanggal_setor');
            $table->decimal('berat_kotor_kg', 8, 2);
            $table->decimal('berat_bersih_kg', 8, 2);
            $table->decimal('harga_satuan_bersih', 10, 2);
            $table->decimal('nilai_kredit', 12, 2);
            $table->string('catatan_petugas', 180)->nullable();
            $table->timestamps();
        });

        Schema::create('penarikan_saldo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nasabah_id')->constrained('nasabah')->cascadeOnDelete();
            $table->date('tanggal_tarik');
            $table->decimal('nominal_tarik', 12, 2);
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikan_saldo');
        Schema::dropIfExists('setoran_sampah');
        Schema::dropIfExists('kategori_sampah');
        Schema::dropIfExists('nasabah');
    }
};
