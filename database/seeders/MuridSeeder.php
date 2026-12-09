<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MuridSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('murids')->insert([
        	'nis' => '111123',
            'nama' => 'Kafka',
            'rombel_id' => '1',
            'rayon_id' => '1',
            'alamat' => 'Jerman',
            'no_telp' => '02121212',
            'jk' => 'laki-laki'
        ]);
    }
}
