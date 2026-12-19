<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Cliente '.fake()->unique()->numerify('####'),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '(11) 91234-5678',
            'cpf' => null,
        ];
    }
}
