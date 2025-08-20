<?php

namespace Database\Factories;

use App\Models\CalonMahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class CalonMahasiswaFactory extends Factory
{
    protected $model = CalonMahasiswa::class;

    public function definition(): array
    {
        $fakultas = array_keys(CalonMahasiswa::FAKULTAS);
        $f = fake()->randomElement($fakultas);
        $prodi = fake()->randomElement(CalonMahasiswa::FAKULTAS[$f]);

        return [
            'nama' => fake()->name(),
            'fakultas' => $f,
            'program_studi' => $prodi,
            'tahun_masuk' => fake()->numberBetween(2023, 2030),
        ];
    }
}
