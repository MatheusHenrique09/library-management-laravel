<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCrudTest extends TestCase
{
    use RefreshDatabase;

    private function employee(): User
    {
        return User::factory()->create();
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Dom Casmurro',
            'author' => 'Machado de Assis',
            'isbn' => '9788535902775',
            'genre' => 'Romance',
            'publication_year' => 1899,
            'price' => '39,90',
            'copies' => 4,
        ], $overrides);
    }

    // ---------- listagem e busca ----------

    public function test_index_lists_books_and_shows_unavailable_badge(): void
    {
        Book::factory()->create(['title' => 'Iracema']);
        Book::factory()->unavailable()->create(['title' => 'O Cortiço']);

        $this->actingAs($this->employee())->get(route('books.index'))
            ->assertOk()->assertSee('Iracema')->assertSee('O Cortiço')->assertSee('Indisponível');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->actingAs($this->employee())->get(route('books.index'))
            ->assertOk()->assertSee('Nenhum livro cadastrado ainda.');
    }

    public function test_search_matches_title_author_and_isbn(): void
    {
        Book::factory()->create(['title' => 'Iracema', 'author' => 'José de Alencar', 'isbn' => '1111111111111']);
        Book::factory()->create(['title' => 'O Alienista', 'author' => 'Machado de Assis', 'isbn' => '2222222222222']);
        $this->actingAs($this->employee());

        $this->get(route('books.index', ['search' => 'Irace']))->assertSee('Iracema')->assertDontSee('O Alienista');
        $this->get(route('books.index', ['search' => 'Machado']))->assertSee('O Alienista')->assertDontSee('Iracema');
        $this->get(route('books.index', ['search' => '2222222222222']))->assertSee('O Alienista')->assertDontSee('Iracema');
    }

    public function test_index_paginates_ten_per_page(): void
    {
        Book::factory()->count(12)->create();

        $this->actingAs($this->employee())->get(route('books.index'))
            ->assertViewHas('books', fn ($b) => $b->count() === 10 && $b->total() === 12);
    }

    public function test_titles_are_escaped_in_the_listing(): void
    {
        Book::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->actingAs($this->employee())->get(route('books.index'))
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    // ---------- cadastro e edição ----------

    public function test_employee_can_create_book(): void
    {
        $this->actingAs($this->employee())->post(route('books.store'), $this->payload())
            ->assertRedirect(route('books.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('books', ['title' => 'Dom Casmurro', 'isbn' => '9788535902775', 'copies' => 4]);
    }

    public function test_price_accepts_comma_and_dot(): void
    {
        $this->actingAs($this->employee());

        $this->post(route('books.store'), $this->payload(['isbn' => '1000000000001', 'price' => '49,90']));
        $this->post(route('books.store'), $this->payload(['isbn' => '1000000000002', 'price' => '49.90']));
        $this->post(route('books.store'), $this->payload(['isbn' => '1000000000003', 'price' => '1.234,56']));

        $this->assertSame(49.9, (float) Book::where('isbn', '1000000000001')->value('price'));
        $this->assertSame(49.9, (float) Book::where('isbn', '1000000000002')->value('price'));
        $this->assertSame(1234.56, (float) Book::where('isbn', '1000000000003')->value('price'));
    }

    public function test_isbn_is_normalized_removing_hyphens(): void
    {
        $this->actingAs($this->employee())
            ->post(route('books.store'), $this->payload(['isbn' => '978-85-359-0277-5']));

        $this->assertDatabaseHas('books', ['isbn' => '9788535902775']);
    }

    public function test_html_tags_are_stripped_from_text_fields(): void
    {
        $this->actingAs($this->employee())
            ->post(route('books.store'), $this->payload(['title' => '<b>Dom</b> Casmurro<script>x</script>']));

        $this->assertDatabaseMissing('books', ['title' => '<b>Dom</b> Casmurro<script>x</script>']);
        $this->assertDatabaseHas('books', ['title' => 'Dom Casmurrox']);
    }

    public function test_create_rejects_invalid_data(): void
    {
        $this->actingAs($this->employee())->post(route('books.store'), $this->payload([
            'title' => '',
            'isbn' => '123',
            'publication_year' => 3000,
            'price' => 'abc',
            'copies' => -1,
        ]))->assertSessionHasErrors(['title', 'isbn', 'publication_year', 'price', 'copies']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_create_rejects_price_above_limit(): void
    {
        $this->actingAs($this->employee())
            ->post(route('books.store'), $this->payload(['price' => '100000,00']))
            ->assertSessionHasErrors('price');
    }

    public function test_isbn_must_be_unique(): void
    {
        Book::factory()->create(['isbn' => '9788535902775']);

        $this->actingAs($this->employee())->post(route('books.store'), $this->payload())
            ->assertSessionHasErrors('isbn');

        $this->assertDatabaseCount('books', 1);
    }

    public function test_edit_form_shows_price_with_comma(): void
    {
        $book = Book::factory()->create(['price' => 39.9]);

        $this->actingAs($this->employee())->get(route('books.edit', $book))
            ->assertOk()->assertSee('value="39,90"', false);
    }

    public function test_update_keeps_its_own_isbn(): void
    {
        $book = Book::factory()->create(['isbn' => '9788535902775']);

        $this->actingAs($this->employee())
            ->put(route('books.update', $book), $this->payload(['copies' => 9]))
            ->assertRedirect(route('books.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('books', ['id' => $book->id, 'copies' => 9]);
    }

    // ---------- permissões ----------

    public function test_guest_cannot_access_or_delete(): void
    {
        $book = Book::factory()->create();

        $this->get(route('books.index'))->assertRedirect(route('login'));
        $this->delete(route('books.destroy', $book))->assertRedirect(route('login'));
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_employee_cannot_delete_book(): void
    {
        $book = Book::factory()->create();

        $this->actingAs($this->employee())->delete(route('books.destroy', $book))->assertForbidden();

        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_admin_can_delete_book(): void
    {
        $book = Book::factory()->create();

        $this->actingAs($this->admin())->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_delete_button_visible_only_for_admin(): void
    {
        Book::factory()->create();

        $this->actingAs($this->employee())->get(route('books.index'))->assertDontSee('title="Excluir"', false);
        $this->actingAs($this->admin())->get(route('books.index'))->assertSee('title="Excluir"', false);
    }
}
