<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'customer_id' => Customer::factory(),
            'loaned_at' => today(),
            'due_at' => today()->addDays(14),
            'returned_at' => null,
        ];
    }

    public function overdue(): static
    {
        return $this->state(fn () => ['loaned_at' => today()->subDays(30), 'due_at' => today()->subDays(10)]);
    }

    public function returned(): static
    {
        return $this->state(fn () => ['returned_at' => today()]);
    }
}
