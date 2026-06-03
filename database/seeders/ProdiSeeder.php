<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $prodi= [
            [
                'fakultas_id' => 1,
                'nama_prodi' => 'Fakultas Teknik',
                'nama_kaprodi' => 'Dr. Ir. Baekhyun, M.T.',
                'alias_prodi' => 'FT',
                'photo_kaprodi' => 'kaprodi-ft.jpg',
            ],
            [
                'fakultas_id' => 2,
                'nama_prodi' => 'Fakultas Ekonomi Bisnis',
                'nama_kaprodi' => 'Prof. Dr. Kyungsoo, M.M.',
                'alias_prodi' => 'FEB',
                'photo_kaprodi' => 'kaprodi-feb.jpg',
            ],
        ];

        foreach ($prodi as $prodi) {
            $prodi['fakultas_id'] = Fakultas::inRandomOrder()->first()->id;
            
            Prodi::create($prodi);
        }
    }

}
