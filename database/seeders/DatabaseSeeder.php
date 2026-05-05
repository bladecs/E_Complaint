<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            EComplaintReferenceSeeder::class,
        ]);

        $roles = Role::query()->get()->keyBy('code');

        User::query()->updateOrCreate(
            ['email' => 'superadmin@ecomplaint.local'],
            [
                'role_id' => $roles['super_admin']->id ?? null,
                'name' => 'Super Admin E-Complaint',
                'username' => 'superadmin',
                'phone' => '081234567890',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'admin.unit@ecomplaint.local'],
            [
                'role_id' => $roles['admin_unit']->id ?? null,
                'name' => 'Admin Unit Akademik',
                'username' => 'admin.unit',
                'phone' => '081234567891',
                'affiliation' => 'Bagian Akademik',
                'position' => 'Admin Unit Layanan',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pelapor@ecomplaint.local'],
            [
                'role_id' => $roles['pelapor']->id ?? null,
                'name' => 'Mahasiswa Pelapor',
                'username' => 'pelapor',
                'phone' => '081234567892',
                'identity_number' => '222443000',
                'affiliation' => 'Teknologi Rekayasa Informatika Industri',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'manajemen@ecomplaint.local'],
            [
                'role_id' => $roles['manajemen']->id ?? null,
                'name' => 'Pimpinan Akademik',
                'username' => 'manajemen',
                'phone' => '081234567893',
                'affiliation' => 'Manajemen Polman Bandung',
                'position' => 'Pimpinan',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );
    }
}
