<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Syamsuddin',
            'email' => 'admin@simfoni.id',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Sample OPDs
        $opds = [
            ['kode' => 'DISDIKBUD', 'nama' => 'Dinas Pendidikan dan Kebudayaan'],
            ['kode' => 'DINKES', 'nama' => 'Dinas Kesehatan'],
            ['kode' => 'DINSOS', 'nama' => 'Dinas Sosial'],
            ['kode' => 'BAPPEDA', 'nama' => 'Badan Perencanaan Pembangunan Daerah'],
            ['kode' => 'DPUPR', 'nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang'],
        ];

        foreach ($opds as $opdData) {
            $opd = Opd::create($opdData);

            // UK (1 per OPD)
            $opd->units()->create([
                'jenis' => 'UK',
                'nama' => 'Sekretariat',
            ]);

            // UP (2-3 per OPD)
            $opd->units()->create([
                'jenis' => 'UP',
                'nama' => 'Bidang Program',
            ]);
            $opd->units()->create([
                'jenis' => 'UP',
                'nama' => 'Bidang Teknis',
            ]);
        }

        // Auditor
        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'auditor@simfoni.id',
            'password' => Hash::make('auditor123'),
            'role' => 'auditor',
            'is_active' => true,
        ]);

        // Operator OPD (linked to first OPD)
        $firstOpd = Opd::first();
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'opd@simfoni.id',
            'password' => Hash::make('opd123'),
            'role' => 'operator_opd',
            'opd_id' => $firstOpd->id,
            'is_active' => true,
        ]);

        // Viewer
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'viewer@simfoni.id',
            'password' => Hash::make('viewer123'),
            'role' => 'viewer',
            'is_active' => true,
        ]);

        $this->call(InstrumenAskiSeeder::class);
    }
}
