<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'fakultas', 'program_studi', 'tahun_masuk',
    ];

    // Sumber pilihan Fakultas -> Program Studi
    public const FAKULTAS = [
        'Fakultas Ekonomi dan Bisnis' => [
            'SI Kewirausahaan',
            'SI Bisnis Digital',
        ],
        'Fakultas Teknologi dan Ilmu Komputer' => [
            'S1 Informatika',
        ],
        'Fakultas Kesehatan' => [
            'D3 Kebidanan',
        ],
        'Fakultas Pertanian dan Kehutanan' => [
            'S1 Agribisnis',
            'S1 Manajemen Hutan',
        ],
    ];
}
