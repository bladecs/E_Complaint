<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EComplaintReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'name' => 'Bagian Akademik',
                'code' => 'akademik',
                'description' => 'Menangani layanan akademik seperti jadwal, nilai, KRS, KHS, dan administrasi perkuliahan.',
                'email' => 'akademik@polman-bandung.ac.id',
                'phone' => '022-0000001',
            ],
            [
                'name' => 'Bagian Kemahasiswaan',
                'code' => 'kemahasiswaan',
                'description' => 'Menangani layanan kemahasiswaan, beasiswa, kegiatan, dan informasi mahasiswa.',
                'email' => 'kemahasiswaan@polman-bandung.ac.id',
                'phone' => '022-0000002',
            ],
            [
                'name' => 'Unit Sarana dan Prasarana',
                'code' => 'sarpras',
                'description' => 'Menangani keluhan fasilitas kampus, ruang kelas, laboratorium, dan prasarana pendukung.',
                'email' => 'sarpras@polman-bandung.ac.id',
                'phone' => '022-0000003',
            ],
            [
                'name' => 'Unit Teknologi Informasi',
                'code' => 'ti',
                'description' => 'Menangani layanan sistem informasi, akun, jaringan, dan aplikasi akademik.',
                'email' => 'ti@polman-bandung.ac.id',
                'phone' => '022-0000004',
            ],
        ];

        foreach ($units as $unit) {
            DB::table('service_units')->updateOrInsert(
                ['code' => $unit['code']],
                array_merge($unit, [
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]),
            );
        }

        $unitIds = DB::table('service_units')->pluck('id', 'code');

        $categories = [
            ['service_unit' => 'akademik', 'name' => 'Jadwal Perkuliahan', 'code' => 'jadwal-perkuliahan', 'priority' => 'normal', 'sla_hours' => 72],
            ['service_unit' => 'akademik', 'name' => 'Nilai dan KHS', 'code' => 'nilai-khs', 'priority' => 'high', 'sla_hours' => 48],
            ['service_unit' => 'akademik', 'name' => 'KRS dan Registrasi', 'code' => 'krs-registrasi', 'priority' => 'high', 'sla_hours' => 48],
            ['service_unit' => 'kemahasiswaan', 'name' => 'Beasiswa', 'code' => 'beasiswa', 'priority' => 'normal', 'sla_hours' => 72],
            ['service_unit' => 'sarpras', 'name' => 'Fasilitas Kelas atau Laboratorium', 'code' => 'fasilitas-kelas-lab', 'priority' => 'normal', 'sla_hours' => 72],
            ['service_unit' => 'ti', 'name' => 'Akun dan Sistem Akademik', 'code' => 'akun-sistem-akademik', 'priority' => 'high', 'sla_hours' => 48],
            ['service_unit' => 'ti', 'name' => 'Jaringan Internet Kampus', 'code' => 'jaringan-internet', 'priority' => 'urgent', 'sla_hours' => 24],
        ];

        foreach ($categories as $category) {
            DB::table('complaint_categories')->updateOrInsert(
                ['code' => $category['code']],
                [
                    'service_unit_id' => $unitIds[$category['service_unit']] ?? null,
                    'name' => $category['name'],
                    'description' => null,
                    'priority' => $category['priority'],
                    'sla_hours' => $category['sla_hours'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }
}
