<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nasabah extends Model
{
    protected $table = 'nasabah';

    protected $fillable = [
        'nomor_buku',
        'nama_lengkap',
        'lingkungan_rt',
        'no_telepon',
        'saldo_tabungan',
        'aktif',
    ];

    protected $casts = [
        'saldo_tabungan' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function setoran(): HasMany
    {
        return $this->hasMany(SetoranSampah::class, 'nasabah_id');
    }
}
