<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisIuran extends Model
{
     use HasFactory;

    protected $table = 'jenis_iuran';

    protected $fillable = [
        'create_by',
        'name',
        'nominal',
        'periode',
        'status',
    ];

    public function user()
    {
        return $this->belongTo(User::class);
    }


    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
