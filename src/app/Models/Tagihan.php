<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    protected $fillable = [
        'jenis_iuran_id',
        'warga_id',
        'nominal',
        'bulan',
        'tahun',
        'status',
    ];

    public function jenisiuran()
    {
        return $this->belongTo(JenisIuran::class);
    }

    public function warga()
    {
        return $this->belongTo(User::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

}
