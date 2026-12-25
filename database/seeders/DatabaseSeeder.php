<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nis' => 'GURU-AKSALA-01'],
            [
                'name' => 'Kania Sartika Dewi',
                'role' => 'guru',
                'school_class_id' => null,
                'password' => Hash::make('aksala123'),
            ]
        );

        User::updateOrCreate(
            ['nis' => 'GURU-FATHIYA-02'],
            [
                'name' => 'Fathiya',
                'role' => 'guru',
                'school_class_id' => null,
                'password' => Hash::make('fathiya123'),
            ]
        );

        User::updateOrCreate(
            ['nis' => 'GURU-DYA-03'],
            [
                'name' => 'Dya',
                'role' => 'guru',
                'school_class_id' => null,
                'password' => Hash::make('dya123'),
            ]
        );

        $muridNames = [
            'Aisyah Rahmadani',
            'Bagas Wijaya',
            'Citra Kusumawardhani',
            'Dimas Prayoga',
            'Eka Safitri',
            'Fajar Nugroho',
            'Gita Maharani',
            'Hafiz Pratama',
            'Indah Permatasari',
            'Joko Susanto',
            'Karina Larasati',
            'Lukman Hakim',
            'Maya Wulandari',
            'Nadia Octavia',
            'Oscar Ramadhan',
            'Putri Anindita',
            'Qori Azzahra',
            'Rizky Firmansyah',
            'Salsa Kamila',
            'Taufik Hidayat',
            'Ulfa Zahira',
            'Vino Mahendra',
            'Wulan Anggraini',
            'Xavier Putra',
            'Yuniarti Kartika',
            'Zaki Alfarizi',
            'Aulia Nabila',
            'Bima Saputra',
            'Desi Cahyani',
            'Fikri Ardiansyah',
            'Hana Melati',
            'Ivan Santoso',
        ];

        foreach ($muridNames as $index => $namaMurid) {
            $nomor = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            User::updateOrCreate(
                ['nis' => 'MRD' . $nomor],
                [
                    'name' => $namaMurid,
                    'role' => 'murid',
                    'school_class_id' => null,
                    'password' => Hash::make('murid' . $nomor),
                ]
            );
        }
    }
}