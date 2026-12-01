<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'jumlah_obat',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'jumlah_obat' => 'integer',
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'siswa_id',
            'id'
        );
    }

    public function obat()
    {
        return $this->belongsTo(
            Obat::class,
            'obat_id',
            'id'
        );
    }
}
