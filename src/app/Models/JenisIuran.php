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
        'priode',
        'status',
    ];

    public function user()
    {
        return $this->belongTo(User::class);
    }

    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class);
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }


}
