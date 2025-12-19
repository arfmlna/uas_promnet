<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PanitiaPLPFactory extends Factory
{
    protected $model = User::class;
    public function definition(): array
    {
        return [
            'no_identitas' => fake()->unique()->bothify('???####???'),
            'name' => fake()->unique()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('panitiaplp123'),
            'levelUser' => 'panitia plp',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }
}
