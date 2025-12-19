<?php

namespace Database\Seeders;

use Database\Factories\DPLFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DPLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DPLFactory::new()->count(24)->create();
    }
}
