<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate([
            'avatar_url'    => 'yuki/kotu.jpg',
            'name'          => 'Admin Desa',
            'email'         => 'admin@gmail.com',
            'password'      => 'admin123',
        ]);
        $admin->assignRole('admin');

        $petugas = User::firstOrCreate([
            'avatar_url'    => 'yuki/kotu.jpg',
            'name'          => 'Petugas Desa',
            'email'         => 'petugas@gmail.com',
            'password'      => 'petugas123',
        ]);
        $petugas->assignRole('petugas');

        $bendahara = User::firstOrCreate([
            'avatar_url'    => 'yuki/kotu.jpg',
            'name'          => 'Bendahara',
            'email'         => 'bendahara@gmail.com',
            'password'      => 'bendahara123',
        ]);
        $bendahara->assignRole('bendahara');

        $kepaladesa = User::firstOrCreate([
            'avatar_url'    => 'yuki/kotu.jpg',
            'name'          => 'Kepala Desa',
            'email'         => 'kepaladesa@gmail.com',
            'password'      => 'kepaladesa123',
        ]);
        $kepaladesa->assignRole('kepaladesa');

        $warga = User::firstOrCreate([
            'avatar_url'    => 'yuki/kotu.jpg',
            'name'          => 'Warga',
            'email'         => 'warga@gmail.com',
            'password'      => 'password',
        ]);
        $warga->assignRole('warga');

    }
}
