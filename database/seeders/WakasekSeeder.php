<?php

namespace Database\Seeders;

use Database\Factories\WakasekFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WakasekSeeder extends Seeder
{
    public function run(): void
    {
        WakasekFactory::new()->count(3)->create();
    }
}
