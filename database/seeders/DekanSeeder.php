<?php

namespace Database\Seeders;

use Database\Factories\DekanFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DekanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DekanFactory::new()->count(3)->create();
    }
}
