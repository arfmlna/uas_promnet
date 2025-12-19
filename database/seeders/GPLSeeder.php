<?php

namespace Database\Seeders;

use Database\Factories\GPLFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GPLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GPLFactory::new()->count(24)->create();
    }
}
