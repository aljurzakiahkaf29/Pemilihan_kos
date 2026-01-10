<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kriterias')->insert([
            ['name' => 'Harga', 'type' => 'cost', 'weight' => 0.30],
            ['name' => 'Jarak ke kampus', 'type' => 'cost', 'weight' => 0.25],
            ['name' => 'Fasilitas', 'type' => 'benefit', 'weight' => 0.20],
            ['name' => 'Keamanan', 'type' => 'benefit', 'weight' => 0.15],
            ['name' => 'Kebersihan', 'type' => 'benefit', 'weight' => 0.10],
        ]);
    }
}
