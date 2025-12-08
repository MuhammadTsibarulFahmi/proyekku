<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatKesehatan extends Model
{
    protected $table = 'alatkesehatans';

    protected $fillable = [
        'nama_alat',
        'kategori',
        'jumlah',
        'kondisi',
        'serial_number',
        'tahun_produksi',
        'merek',
    ];
}
