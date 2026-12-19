<?php

namespace Tests\Unit;

use App\Models\Book;
use Tests\TestCase;

class BookTest extends TestCase
{
    public function test_book_with_copies_is_available(): void
    {
        $this->assertTrue((new Book(['copies' => 1]))->isAvailable());
    }

    public function test_book_without_copies_is_unavailable(): void
    {
        $this->assertFalse((new Book(['copies' => 0]))->isAvailable());
    }
}
