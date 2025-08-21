<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class UserTokenFactory extends Factory
{
    protected $model = UserToken::class;

    public function definition(): array
    {
        return [
            'token' => Str::random(10),
            'is_used' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'expires_at' => Carbon::now(),
            'type' => $this->faker->word(),

            'user_id' => User::factory(),
        ];
    }
}
