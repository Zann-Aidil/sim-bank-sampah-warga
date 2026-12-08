<?php

namespace App\Services;

use InvalidArgumentException;

class KonversiKodeSampah
{
    /**
     * Kamus awalan kode jenis pada tabel kategori_sampah:
     * ORG = Organik Kompos, PLK = Plastik Daur Ulang,
     * KRT = Kertas dan Karton, LGM = Logam dan Kaleng.
     */
    private const PETA_AWALAN = [
        'ORG' => [
            'kelompok' => 'Organik Kompos',
            'potongan_bawaan' => 15.0,
            'batas_kadar_air' => 'Penyusutan kelembaban kompos 15 persen',
        ],
        'PLK' => [
            'kelompok' => 'Plastik Daur Ulang',
            'potongan_bawaan' => 5.0,
            'batas_kadar_air' => 'Potongan label dan sisa cairan 5 persen',
        ],
        'KRT' => [
            'kelompok' => 'Kertas dan Karton',
            'potongan_bawaan' => 8.0,
            'batas_kadar_air' => 'Potongan staples dan kelembaban kertas 8 persen',
        ],
        'LGM' => [
            'kelompok' => 'Logam dan Kaleng',
            'potongan_bawaan' => 2.0,
            'batas_kadar_air' => 'Potongan residu karat ringan 2 persen',
        ],
    ];

    public function terjemahkanKode(string $kodeJenis): array
    {
        $bagian = explode('-', strtoupper(trim($kodeJenis)));
        $awalan = $bagian[0] ?? '';

        if (!isset(self::PETA_AWALAN[$awalan])) {
            throw new InvalidArgumentException("Awalan kode sampah tidak dikenali: {$kodeJenis}");
        }

        return [
            'awalan' => $awalan,
            'sub_varian' => $bagian[1] ?? 'UMUM',
            'kelompok_material' => self::PETA_AWALAN[$awalan]['kelompok'],
            'potongan_sortir_persen' => self::PETA_AWALAN[$awalan]['potongan_bawaan'],
            'keterangan_sortir' => self::PETA_AWALAN[$awalan]['batas_kadar_air'],
        ];
    }

    public function hitungSetoranBersih(
        string $kodeJenis,
        float $beratKotorKg,
        float $hargaDasarKg,
        ?float $potonganSortirManual = null
    ): array {
        if ($beratKotorKg <= 0 || $hargaDasarKg < 0) {
            throw new InvalidArgumentException('Berat timbangan harus lebih dari nol dan harga dasar tidak boleh negatif.');
        }

        $infoKode = $this->terjemahkanKode($kodeJenis);
        $persenPotongan = $potonganSortirManual ?? $infoKode['potongan_sortir_persen'];
        $rasioBersih = max(0, (100 - $persenPotongan) / 100);

        $beratBersih = round($beratKotorKg * $rasioBersih, 2);
        $nilaiKredit = round($beratBersih * $hargaDasarKg, 2);

        return [
            'kelompok_material' => $infoKode['kelompok_material'],
            'keterangan_sortir' => $infoKode['keterangan_sortir'],
            'persen_potongan' => $persenPotongan,
            'berat_bersih_kg' => $beratBersih,
            'harga_satuan_bersih' => round($hargaDasarKg, 2),
            'nilai_kredit' => $nilaiKredit,
        ];
    }
}
