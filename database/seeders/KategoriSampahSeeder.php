<?php

namespace Database\Seeders;

use App\Models\KategoriSampah;
use App\Services\KonversiKodeSampah;
use Illuminate\Database\Seeder;

class KategoriSampahSeeder extends Seeder
{
    public function run(): void
    {
        $konversi = new KonversiKodeSampah();

        $daftarAwal = [
            ['kode_jenis' => 'PLK-PET01', 'nama_jenis' => 'Botol Plastik PET Bening', 'harga_dasar_kg' => 4200],
            ['kode_jenis' => 'PLK-HDPE2', 'nama_jenis' => 'Jerigen dan Tutup Botol HDPE', 'harga_dasar_kg' => 3600],
            ['kode_jenis' => 'KRT-KRD01', 'nama_jenis' => 'Kardus Cokelat Kering', 'harga_dasar_kg' => 2300],
            ['kode_jenis' => 'KRT-HVS02', 'nama_jenis' => 'Arsip Kertas HVS Putih', 'harga_dasar_kg' => 2800],
            ['kode_jenis' => 'LGM-ALM01', 'nama_jenis' => 'Kaleng Minuman Aluminium', 'harga_dasar_kg' => 11500],
            ['kode_jenis' => 'ORG-KMP01', 'nama_jenis' => 'Sisa Sayur Bahan Kompos', 'harga_dasar_kg' => 800],
        ];

        foreach ($daftarAwal as $item) {
            $hasilPola = $konversi->terjemahkanKode($item['kode_jenis']);

            KategoriSampah::updateOrCreate(
                ['kode_jenis' => $item['kode_jenis']],
                [
                    'nama_jenis' => $item['nama_jenis'],
                    'kelompok_material' => $hasilPola['kelompok_material'],
                    'harga_dasar_kg' => $item['harga_dasar_kg'],
                    'persen_potongan_sortir' => $hasilPola['potongan_sortir_persen'],
                ]
            );
        }
    }
}
