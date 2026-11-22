<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nama' => 'Zulfa Urbun',
                'nim' => '13242520092',
                'prodi' => 'Ilmu Kelautan',
                'email' => 'zlfabn@gmail.com',
                'nohp' => '085145293746',
                'foto' => 'foto/hld.jpg',
            ],
            [
                'nama' => 'Felix Viar',
                'nim' => '13242520029',
                'prodi' => 'Teknik Sipil',
                'email' => 'flxvh@gmail.com',
                'nohp' => '087824301865',
                'foto' => 'foto/hld.jpg',
            ],
        ]);
    }
}