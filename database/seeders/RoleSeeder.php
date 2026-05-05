<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Super Admin', 'code' => 'super_admin', 'description' => 'Pengelola konfigurasi dan master data sistem E-Complaint.'],
            ['name' => 'Admin Unit', 'code' => 'admin_unit', 'description' => 'Petugas unit layanan yang menangani keluhan masuk.'],
            ['name' => 'Pelapor', 'code' => 'pelapor', 'description' => 'Mahasiswa atau karyawan yang menyampaikan keluhan layanan akademik dan fasilitas.'],
            ['name' => 'Manajemen', 'code' => 'manajemen', 'description' => 'Pimpinan yang memantau kinerja penanganan keluhan melalui dashboard analitik.'],
        ] as $role) {
            Role::query()->updateOrCreate(
                ['code' => $role['code']],
                $role,
            );
        }
    }
}
