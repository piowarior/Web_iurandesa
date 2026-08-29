<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions(); 
        // ini fungsinya untuk membersihkan cache permission agar permission bisa di update saat run seed selesai
        // tanpanya permission tidak akan bisa di update saat run seed selesai

        $permissions = [
            'manage users',
            'view users',
            'create users',
            'update users',
            'delete users',
            'manage roles',
            'view roles',
            'create roles',
            'update roles',
            'delete roles',
            'manage permissions',
            'view permissions',
            'create permissions',
            'update permissions',
            'delete permissions',
            'manage iuran',
            'view iuran',
            'create iuran',
            'update iuran',
            'delete iuran',
            'manage pembayaran',
            'view pembayaran',
            'create pembayaran',
            'update pembayaran',
            'delete pembayaran',
            'manage pelaporan',
            'view pelaporan',
            'create pelaporan',
            'update pelaporan',
            'delete pelaporan',
            'manage notifikasi',
            'view notifikasi',
            'create notifikasi',
            'update notifikasi',
            'delete notifikasi',
            'manage laporan',
            'view laporan',
            'create laporan',
            'update laporan',
            'delete laporan',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $roles = [
            'admin',
            'petugas',
            'bendahara',
            'kepaladesa',
            'warga'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Assign permissions to admin role
        $adminRole = Role::findByName('admin');
        $adminRole->syncPermissions($permissions);

        // Assign permissions to petugas role
        $petugasRole = Role::findByName('petugas');
        $petugasRole->syncPermissions($permissions);

        // Assign permissions to bendahara role
        $bendaharaRole = Role::findByName('bendahara');
        $bendaharaRole->syncPermissions($permissions);

        // Assign permissions to kepala_desa role
        $kepaladesaRole = Role::findByName('kepaladesa');
        $kepaladesaRole->syncPermissions($permissions);

        // Assign permissions to warga role
        $wargaRole = Role::findByName('warga');
        $wargaRole->syncPermissions($permissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        // baris kode di atas fungsinya untuk membersihkan cache permission
        // tanpanya permission tidak akan bisa di update saat run seed selesai
    }
}
