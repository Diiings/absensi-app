<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat User Admin untuk Login
        User::create([
            'name' => 'Admin HR',
            'email' => 'admin@kantor.com',
            'password' => bcrypt('password123'), // Passwordnya 'password123'
        ]);

        // 2. Buat 15 Data Pegawai Dummy
        Employee::factory(15)->create();
    }
}
