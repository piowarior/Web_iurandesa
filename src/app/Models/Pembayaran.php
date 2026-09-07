<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id',
        'tanggal_bayar',
        'metode',
        'bukti_pembayaran',
        'terverifikasi',
    ];

    // Relasi ke jenis iuran (many to one)
    public function tagihan()
    {
        return $this->belongTo(Tagihan::class);
    }

}
