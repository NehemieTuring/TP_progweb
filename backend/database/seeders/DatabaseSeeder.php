<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Appeler le DeliverySeeder qui remplit toutes les tables avec 20 données
        $this->call([
            DeliverySeeder::class,
        ]);
    }
}
