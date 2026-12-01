<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obats';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }
}
