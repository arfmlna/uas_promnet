<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DekanFactory extends Factory
{
    protected $model = User::class;
    protected static ?string $password;
    
    public function definition(): array
    {
        return [
            'no_identitas' => fake()->unique()->bothify('???####???'),
            'name' => fake()->unique()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('dekan123'),
            'levelUser' => 'dekan',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }
}
