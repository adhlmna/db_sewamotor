<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DataMotor;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@gmail.com',
            'role' => '1',
            'status' => 1,
            'hp' => '085811018215',
            'password' => bcrypt('kkjlmkko'),
        ]);
        User::create([
            'nama' => 'Ultraman Ardhi',
            'email' => 'ardhifadhli16@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '085811018215',
            'password' => bcrypt('kkjlmkko'),
        ]);
         User::create([
            'nama' => 'ArdhiBoy',
            'email' => 'ardhifadhli@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '085811018215',
            'password' => bcrypt('kkjlmkko'),
        ]);
        DataMotor::create([
            'namamotor' => 'vario',
            'jenis' => 'Honda',
            'harga' => 100000,
        ]);
    }
}
