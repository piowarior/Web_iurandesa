<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kontak extends Model
{
    use HasFactory;

    protected $table = 'kontak';

    protected $fillable = [
        'user_id',
        'nama',
        'nomor_wa',
        'link_kontak',
        'status',
    ];

    public function user()
    {
        return $this->belongTo(User::class);
    }
}
