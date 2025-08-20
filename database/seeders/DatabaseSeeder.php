<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CalonMahasiswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        CalonMahasiswa::factory()->count(15)->create();
    }
}
