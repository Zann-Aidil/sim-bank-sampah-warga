<?php

namespace App\Http\Controllers;

use App\Models\KategoriSampah;
use App\Models\Nasabah;
use App\Models\SetoranSampah;
use App\Services\KonversiKodeSampah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class SetoranController
{
    public function __construct(
        private readonly KonversiKodeSampah $konversiKode
    ) {
    }

    public function halamanUtama(Request $request): View
    {
        try {
            $daftarNasabah = Nasabah::where('aktif', true)->orderBy('nama_lengkap')->get();
            $daftarKategori = KategoriSampah::orderBy('kode_jenis')->get();

            $querySetoran = SetoranSampah::with(['nasabah', 'kategori'])
                ->orderByDesc('tanggal_setor')
                ->orderByDesc('id');

            if ($request->filled('rt')) {
                $rt = $request->string('rt')->toString();
                $querySetoran->whereHas('nasabah', fn ($q) => $q->where('lingkungan_rt', $rt));
            }

            if ($request->filled('kode_awalan')) {
                $awalan = strtoupper($request->string('kode_awalan')->toString()) . '-%';
                $querySetoran->whereHas('kategori', fn ($q) => $q->where('kode_jenis', 'like', $awalan));
            }

            $riwayatSetoran = $querySetoran->limit(40)->get();
            $ringkasan = [
                'total_berat_bersih' => $riwayatSetoran->sum('berat_bersih_kg'),
                'total_kredit' => $riwayatSetoran->sum('nilai_kredit'),
                'jumlah_transaksi' => $riwayatSetoran->count(),
            ];

            return view('setoran.index', [
                'daftarNasabah' => $daftarNasabah,
                'daftarKategori' => $daftarKategori,
                'riwayatSetoran' => $riwayatSetoran,
                'ringkasan' => $ringkasan,
                'galatDatabase' => null,
            ]);
        } catch (Throwable $e) {
            return view('setoran.index', [
                'daftarNasabah' => collect(),
                'daftarKategori' => collect(),
                'riwayatSetoran' => collect(),
                'ringkasan' => ['total_berat_bersih' => 0, 'total_kredit' => 0, 'jumlah_transaksi' => 0],
                'galatDatabase' => 'Koneksi ke database MySQL gagal dibuka. Periksa layanan kontainer db atau konfigurasi .env lalu muat ulang halaman.',
            ]);
        }
    }

    public function simpanWeb(Request $request): RedirectResponse
    {
        $data = $this->validasiPermintaan($request);
        $this->prosesTransaksiSetoran($data);

        return redirect()
            ->route('setoran.index')
            ->with('status_sukses', 'Setoran timbangan berhasil dicatat dan saldo buku tabungan warga telah diperbarui.');
    }

    public function simpanApi(Request $request): JsonResponse
    {
        $data = $this->validasiPermintaan($request);
        $setoran = $this->prosesTransaksiSetoran($data);

        return response()->json([
            'pesan' => 'Transaksi setoran sampah tercatat.',
            'data' => $setoran->load(['nasabah', 'kategori']),
        ], 201);
    }

    public function daftarApi(Request $request): JsonResponse
    {
        $query = SetoranSampah::with(['nasabah', 'kategori'])->orderByDesc('tanggal_setor');

        if ($request->filled('nasabah_id')) {
            $query->where('nasabah_id', $request->integer('nasabah_id'));
        }

        return response()->json([
            'data' => $query->limit(50)->get(),
        ]);
    }

    private function validasiPermintaan(Request $request): array
    {
        return $request->validate([
            'nasabah_id' => ['required', 'exists:nasabah,id'],
            'kategori_sampah_id' => ['required', 'exists:kategori_sampah,id'],
            'tanggal_setor' => ['required', 'date'],
            'berat_kotor_kg' => ['required', 'numeric', 'min:0.2', 'max:500'],
            'catatan_petugas' => ['nullable', 'string', 'max:180'],
        ]);
    }

    private function prosesTransaksiSetoran(array $data): SetoranSampah
    {
        return DB::transaction(function () use ($data) {
            $kategori = KategoriSampah::findOrFail($data['kategori_sampah_id']);
            $nasabah = Nasabah::lockForUpdate()->findOrFail($data['nasabah_id']);

            $perhitungan = $this->konversiKode->hitungSetoranBersih(
                $kategori->kode_jenis,
                (float) $data['berat_kotor_kg'],
                (float) $kategori->harga_dasar_kg,
                (float) $kategori->persen_potongan_sortir
            );

            $setoran = SetoranSampah::create([
                'nasabah_id' => $nasabah->id,
                'kategori_sampah_id' => $kategori->id,
                'tanggal_setor' => $data['tanggal_setor'],
                'berat_kotor_kg' => $data['berat_kotor_kg'],
                'berat_bersih_kg' => $perhitungan['berat_bersih_kg'],
                'harga_satuan_bersih' => $perhitungan['harga_satuan_bersih'],
                'nilai_kredit' => $perhitungan['nilai_kredit'],
                'catatan_petugas' => $data['catatan_petugas'] ?? $perhitungan['keterangan_sortir'],
            ]);

            $nasabah->increment('saldo_tabungan', $perhitungan['nilai_kredit']);

            return $setoran;
        });
    }
}
