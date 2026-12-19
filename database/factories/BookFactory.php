<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'Livro '.fake()->unique()->numerify('####'),
            'author' => 'Autor Teste',
            'isbn' => fake()->unique()->isbn13(),
            'genre' => 'Romance',
            'publication_year' => 2000,
            'price' => 49.90,
            'copies' => 3,
        ];
    }

    /** Livro sem exemplares disponíveis. */
    public function unavailable(): static
    {
        return $this->state(fn () => ['copies' => 0]);
    }
}
