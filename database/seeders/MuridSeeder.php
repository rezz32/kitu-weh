<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MuridSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 3; $i++) {
            DB::table('rombels')->insert([
                'nama_rombel' => 'PPLG XI-' . $i,
            ]);

            DB::table('rayons')->insert([
                'nama_rayon' => 'Rayon ' . $faker->city,
            ]);
        }

        // insert data ke table pegawai menggunakan Faker
        for ($i = 1; $i <= 5; $i++) {
            DB::table('murids')->insert([
                'nis' => $faker->numberBetween(100000, 999999),
                'nama' => $faker->name,
                'rombel_id' => rand(1, 3),
                'rayon_id' => rand(1, 3),
                'alamat' => $faker->address,
                'no_telp' => $faker->phoneNumber,
                'jk' => $faker->randomElement(['laki-laki', 'perempuan']),
            ]);
        }
    }
}