<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranSampah extends Model
{
    protected $table = 'setoran_sampah';

    protected $fillable = [
        'nasabah_id',
        'kategori_sampah_id',
        'tanggal_setor',
        'berat_kotor_kg',
        'berat_bersih_kg',
        'harga_satuan_bersih',
        'nilai_kredit',
        'catatan_petugas',
    ];

    protected $casts = [
        'tanggal_setor' => 'date',
        'berat_kotor_kg' => 'decimal:2',
        'berat_bersih_kg' => 'decimal:2',
        'harga_satuan_bersih' => 'decimal:2',
        'nilai_kredit' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSampah::class, 'kategori_sampah_id');
    }
}
