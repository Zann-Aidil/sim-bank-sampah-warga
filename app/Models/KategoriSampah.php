<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriSampah extends Model
{
    protected $table = 'kategori_sampah';

    protected $fillable = [
        'kode_jenis',
        'nama_jenis',
        'kelompok_material',
        'harga_dasar_kg',
        'persen_potongan_sortir',
    ];

    protected $casts = [
        'harga_dasar_kg' => 'decimal:2',
        'persen_potongan_sortir' => 'decimal:2',
    ];

    public function setoran(): HasMany
    {
        return $this->hasMany(SetoranSampah::class, 'kategori_sampah_id');
    }
}
