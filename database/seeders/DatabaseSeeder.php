<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Reset cached roles and permissions dari Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Buat Roles (Hak Akses)
        $roleCeo = Role::create(['name' => 'CEO']);
        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        $roleAdminCabang = Role::create(['name' => 'Admin Cabang']);
        $roleKasir = Role::create(['name' => 'Kasir']);

        // 3. Buat Data 6 Cabang BREVA
        $branches = [
            ['name' => 'BREVA Aether', 'address' => 'Pusat / Flagship Store', 'phone' => '08111111111', 'is_active' => true],
            ['name' => 'BREVA Urban', 'address' => 'City Center', 'phone' => '08222222222', 'is_active' => true],
            ['name' => 'BREVA Garden', 'address' => 'Botanical Area', 'phone' => '08333333333', 'is_active' => true],
            ['name' => 'BREVA Nocturne', 'address' => 'Nightlife District', 'phone' => '08444444444', 'is_active' => true],
            ['name' => 'BREVA Social', 'address' => 'Community Hub', 'phone' => '08555555555', 'is_active' => true],
            ['name' => 'BREVA Atelier', 'address' => 'Creative Space', 'phone' => '08666666666', 'is_active' => true],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }

        // Ambil ID cabang pusat (BREVA Aether) untuk contoh penempatan karyawan
        $pusatBranch = Branch::where('name', 'BREVA Aether')->first();

        // 4. Buat Akun Super Admin
        $superAdmin = User::create([
            'name' => 'Yang Mulia Super Admin',
            'email' => 'admin@breva.com',
            'password' => Hash::make('password'), // Password default: password
            'branch_id' => null, // Null karena Super Admin menguasai semua cabang
        ]);
        $superAdmin->assignRole($roleSuperAdmin);

        // 5. Buat Akun Contoh Admin Cabang (Ditempatkan di cabang Aether)
        $adminAether = User::create([
            'name' => 'Admin Aether',
            'email' => 'aether@breva.com',
            'password' => Hash::make('password'), // Password default: password
            'branch_id' => $pusatBranch->id,
        ]);
        $adminAether->assignRole($roleAdminCabang);
    }
}