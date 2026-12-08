<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NasabahController
{
    public function index(Request $request): JsonResponse
    {
        $query = Nasabah::query()->orderBy('nomor_buku');

        if ($request->filled('rt')) {
            $query->where('lingkungan_rt', $request->string('rt'));
        }

        if ($request->filled('q')) {
            $kataKunci = '%' . $request->string('q') . '%';
            $query->where(function ($sub) use ($kataKunci) {
                $sub->where('nama_lengkap', 'like', $kataKunci)
                    ->orWhere('nomor_buku', 'like', $kataKunci);
            });
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $tervalidasi = $request->validate([
            'nomor_buku' => ['required', 'string', 'max:20', 'unique:nasabah,nomor_buku'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'lingkungan_rt' => ['required', 'string', 'max:15'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $nasabah = Nasabah::create($tervalidasi);

        return response()->json([
            'pesan' => 'Data buku tabungan nasabah tersimpan.',
            'data' => $nasabah,
        ], 201);
    }

    public function show(Nasabah $nasabah): JsonResponse
    {
        $nasabah->load(['setoran.kategori']);

        return response()->json([
            'data' => $nasabah,
        ]);
    }

    public function tarikSaldo(Request $request, Nasabah $nasabah): JsonResponse
    {
        $tervalidasi = $request->validate([
            'tanggal_tarik' => ['required', 'date'],
            'nominal_tarik' => ['required', 'numeric', 'min:5000'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        // Sisakan minimal Rp 2.000 agar buku rekening warga tetap tercatat aktif di pembukuan RW.
        $batasTarik = max(0, (float) $nasabah->saldo_tabungan - 2000);
        if ((float) $tervalidasi['nominal_tarik'] > $batasTarik) {
            return response()->json([
                'pesan' => 'Saldo tidak mencukupi setelah dikurangi saldo mengendap Rp 2.000.',
                'batas_penarikan' => $batasTarik,
            ], 422);
        }

        DB::transaction(function () use ($nasabah, $tervalidasi) {
            DB::table('penarikan_saldo')->insert([
                'nasabah_id' => $nasabah->id,
                'tanggal_tarik' => $tervalidasi['tanggal_tarik'],
                'nominal_tarik' => $tervalidasi['nominal_tarik'],
                'keterangan' => $tervalidasi['keterangan'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $nasabah->decrement('saldo_tabungan', (float) $tervalidasi['nominal_tarik']);
        });

        return response()->json([
            'pesan' => 'Penarikan saldo tabungan warga berhasil dicatat.',
            'saldo_akhir' => $nasabah->fresh()->saldo_tabungan,
        ]);
    }
}
