<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Holiday;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Holiday::create(['date' => '2026-01-01', 'description' => 'Tahun Baru Masehi']);
        Holiday::create(['date' => '2026-08-17', 'description' => 'Hari Kemerdekaan RI']);
        Holiday::create(['date' => '2026-12-25', 'description' => 'Hari Raya Natal']);
    }
}
