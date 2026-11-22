<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parkir extends Model
{
    protected $table = 'parkir';

    protected $fillable = [
        'user_id',
        'jenis_kendaraan',
        'jumlah',
        'harga_satuan',
        'total_bayar',
    ];

    public function petugas ()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
