<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\KetuaProdiFactory;
use Illuminate\Database\Seeder;

class KetuaProdiSeeder extends Seeder
{
    public function run(): void
    {
        KetuaProdiFactory::new()->count(8)->create();
    }
}
