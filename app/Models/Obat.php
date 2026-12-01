<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    protected $casts = [
        'jumlah_stok' => 'integer',
        'tanggal_kadaluarsa' => 'date',
    ];

    public function kunjungan()
    {
        return $this->hasMany(
            Kunjungan::class,
            'obat_id',
            'id'
        );
    }
}
