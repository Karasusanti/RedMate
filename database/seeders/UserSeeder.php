<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'pelatih@redmate.sch.id'],
            [
                'username' => 'pelatih',
                'password' => Hash::make('password123'),
                'role' => 'pelatih',
                'grade_class' => 'Pembina PMR Wira',
                'is_active' => true,
            ]
        );

        $muridList = [
            ['username' => 'murid01', 'email' => 'murid@redmate.sch.id', 'grade_class' => 'XI PPLG 1'],
            ['username' => 'murid02', 'email' => 'ahmad@redmate.sch.id', 'grade_class' => 'XI TJKT 2'],
            ['username' => 'murid03', 'email' => 'siti@redmate.sch.id', 'grade_class' => 'X DKV 1'],
            ['username' => 'murid04', 'email' => 'dimas@redmate.sch.id', 'grade_class' => 'XI PPLG 2'],
            ['username' => 'murid05', 'email' => 'zahra@redmate.sch.id', 'grade_class' => 'X PMN 1'],
        ];

        foreach ($muridList as $item) {
            User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'username' => $item['username'],
                    'password' => Hash::make('password123'),
                    'role' => 'murid',
                    'grade_class' => $item['grade_class'],
                    'is_active' => true,
                ]
            );
        }

        User::firstOrCreate(
            ['email' => 'guest@redmate.sch.id'],
            [
                'username' => 'tamu01',
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'grade_class' => 'Tamu',
                'is_active' => true,
            ]
        );
    }
}
