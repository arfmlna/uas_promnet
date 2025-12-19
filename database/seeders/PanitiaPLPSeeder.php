<?php

namespace Database\Seeders;

use Database\Factories\PanitiaPLPFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PanitiaPLPSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PanitiaPLPFactory::new()->count(10)->create();
    }
}
