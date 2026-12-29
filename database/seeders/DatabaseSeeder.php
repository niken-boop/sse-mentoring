<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (Admin/HSE, Mentor, & Contoh Mentee)
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin HSE',
            'email' => 'admin@sse.test',
            'password' => Hash::make('password'),
            'role' => 'admin_hse',
            'jabatan' => 'HSE Coordinator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mentorId = DB::table('users')->insertGetId([
            'name' => 'FIRDAUS',
            'email' => 'mentor1@sse.test',
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'jabatan' => 'Rig Supt',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $menteeId = DB::table('users')->insertGetId([
            'name' => 'MASRI',
            'email' => 'masri@sse.test',
            'password' => Hash::make('password'),
            'role' => 'mentee',
            'jabatan' => 'TOOLPUSHER',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Seed Contoh Profil SSE
        DB::table('sse_profiles')->insert([
            'mentee_id' => $menteeId,
            'mentor_id' => $mentorId,
            'jabatan_sse' => 'Tool Pusher',
            'kontraktor' => 'PT. Patra Drilling Contractor',
            'no_kru' => 'A001',
            'start_sse' => '2026-07-01',
            'status_sse' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Master Item Aspek I (HSE) - Sama untuk semua jabatan
        $aspekHse = [
            'Keterlibatan pada saat TGSM',
            'Pelaksanaan Hand Over',
            'Keterlibatan pada saat PJSM',
            'Melakukan Analisa Bahaya sebelum dan saat bekerja',
            'SWA (HSSE Golden Rules)',
            'HSE Observation & BBS',
            'Risk Assessment / JSA',
            'Tanggap Darurat',
            'Cara berkoordinasi',
            'OH IH',
        ];

        // 4. Master Item Aspek II (Pemahaman Istilah Penting) - Sama untuk semua jabatan
        $aspekIstilah = [
            'Human Performance (Skill Base, Knowledge Base, Rule Base)',
            'AKHLAK',
            'SIAP',
            'DCU, Fit To Task, Fit To Work',
            'CLSR / 9 Perilaku Wajib',
            'SWC',
            'Salam Lima Jari',
            'SI TEPAT, KARIB',
            'HFIF',
            'Colour Coding',
            'Housekeeping',
            'SSD',
        ];

        // 5. Master Item Aspek III (Tugas Pekerjaan) - Spesifik per Jabatan (Dari 6 Sheet Excel)
        $aspekTugasPerJabatan = [
            'Rigger' => [
                'Memandu ke spot tujuan',
                'Memasang Barricade / Lifting Zone',
                'Memasang Warning Sign',
                'Mengikat sesuai COG',
                'Menjadi Buddy system di perjalanan',
                'Memberi Signal standard',
                'Memastikan setiap manuver',
                'Menggunakan Rompi',
                'Mengikat muatan sehingga secure diperjalanan',
                'Melakukan House keeping kendaraan',
            ],
            'Roustabout' => [
                'Prepare Kebutuhan Dimeja wpf',
                'Mengikat Tubular',
                'Memandu dengan Tag Line',
                'Mengunakan Hand off tool',
                'Melayani Tubular dari dan ke Tubular',
                'House keeping',
                'Membantu Pemasangan Circulating',
                'Mempersiapkan tubing elevator',
                'Mempersiapkan Power tong',
                'Mempersiapkan Rod Tong',
                'Mempersiapkan Kunci Kunci',
                'Manual handling dengan kunci',
                'Manual Handling mengangkat tool',
            ],
            'Floorman' => [
                'Pemeriksaan Handling Tools',
                'Melayani pemasangan elevator tubing Cabut Lay down',
                'NU / ND BOP',
                'Rig Up rig down WPF',
                'Mengoperasikan Rod Tong',
                'Mengoperasikan Power tong',
                'Manual Handling Menggunakan Kunci',
                'Manual Handling pengangkatan tool',
                'Hole Monitoring',
                'Tripping, Pulling',
                'Cabut masuk Pipa',
                'Rig Up Rig Down',
                'Moving',
            ],
            'Derrickman' => [
                'Pemeriksaan Mud Pump',
                'Pemeriksaan Drop Object',
                'Melayani pemasangan elevator tubing Cabut Lay down dan menyusun pipa di RPF',
                'NU / ND BOP',
                'Rig Up rig down WPF',
                'Menghitung Volume Tangki dan Pump Capacity',
                'Line Up circulating line',
                'Melakukan record data hasil SWAB',
                'Manual Handling pengangkatan tool',
                'Hole Monitoring',
                '3S While Tripping, 3S While Pulling',
                'Mengarahkan Floorman dan Roustabout',
                'Rig Up Rig Down',
                'Moving',
            ],
            'Tool Pusher' => [
                'Menyiapkan Rencana kerja 12 jam dan ketersediaan alat pendukung',
                'Mengawasi Pekerjaan Kritikal dan Moving',
                'Berkordinasi dengan Rig Supt dan WSR',
                'Memberikan Perintah dan pesan keselamatan kepada Driller',
                'Rig Up rig down',
                'Test BOP',
                'Memastikan Tally',
                'Memastikan Drill Well Control dan Safety',
                'Menjalankan tugas sebagai Area Controller pada setiap SWC',
                'Memastikan komunikasi saat pengawasan ketika menggantikan Driller',
                'Mengontrol Pelaksanaan mentoring SSE',
                'Mengontrol pencapaian target ROM',
                'Mengontrol terciptanya House keeping yang baik',
                'Mengontrol pelaksanaan program maintenance',
            ],
            'Rig Supt' => [
                'Mengawasi Pekerjaan Kritikal dan Moving',
                'Mempersiapkan kebutuhan operasional',
                'Memberikan Perintah dan pesan keselamatan kepada Tool pusher',
                'Skill Komunikasi terhadap External/Internal',
                'Melaporkan pekerjaan ke Area manager & WSR',
                'Mengontrol Pencapaian VnV',
                'Mengontrol Inspeksi RnC',
                'Melakukan monitoring sebagai Area Controller',
                'Melakukan monitoring Rig Up/Rig Down',
                'Menjalankan Program HSSE',
                'Melakukan Supervisi',
                'Memahami Pelaporan ERP',
                'Mengoptimalkan Maintenance Program',
                'Memberi instruksi kepada toolpusher',
                'Pembagian pengawasan ketika moving',
                'Memberikan penilaian kepada bawahan',
                'Mempersentasikan morning report',
            ],
        ];

        $rows = [];
        $now = now();

        foreach ($aspekTugasPerJabatan as $jabatan => $tugasList) {
            foreach ($aspekHse as $idx => $item) {
                $rows[] = [
                    'jabatan' => $jabatan,
                    'aspek' => 'I_HSE',
                    'urutan' => $idx + 1,
                    'nama_item' => $item,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($aspekIstilah as $idx => $item) {
                $rows[] = [
                    'jabatan' => $jabatan,
                    'aspek' => 'II_ISTILAH_PENTING',
                    'urutan' => $idx + 1,
                    'nama_item' => $item,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($tugasList as $idx => $item) {
                $rows[] = [
                    'jabatan' => $jabatan,
                    'aspek' => 'III_TUGAS_PEKERJAAN',
                    'urutan' => $idx + 1,
                    'nama_item' => $item,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('mentoring_templates')->insert($rows);
    }
}