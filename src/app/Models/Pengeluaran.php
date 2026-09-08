<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = "pengeluaran";

    protected $fillable = [
        'jenis_iuran_id',
        'deskripsi',
        'nominal',
        'tanggal',
        'status',
    ];

    public function jenisIuran()
    {
        return $this->belongTo(JenisIuran::class);
    }
}
