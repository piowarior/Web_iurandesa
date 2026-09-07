<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfileWarga extends Model
{
    use HasFactory;

    protected $table = 'profile_warga';
    protected $fillable = [
        'warga_id',
        'nik',
        'nama',
        'rt',
        'rw',
    ];

    public function user()
    {
        return $this->belongTo(User::class)
    }
}
