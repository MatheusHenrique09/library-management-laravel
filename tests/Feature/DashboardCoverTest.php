<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardCoverTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $o = []): array
    {
        return array_merge([
            'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9788535902775',
            'genre' => 'Tecnologia', 'publication_year' => 2008, 'price' => '89,90', 'copies' => 5,
        ], $o);
    }

    public function test_counters_match_seeded_data(): void
    {
        Book::factory()->count(3)->create(['genre' => 'Ficção']);
        Book::factory()->count(2)->unavailable()->create(['genre' => 'Infantil']);

        $r = $this->actingAs(User::factory()->create())->get(route('books.index'))->assertOk();
        $r->assertSee('id="stat-total">5<', false)
            ->assertSee('id="stat-available">3<', false)
            ->assertSee('id="stat-unavailable">2<', false)
            ->assertSee('id="stat-genres">2<', false);
    }

    public function test_genre_filter_returns_only_that_genre_and_combines_with_search(): void
    {
        Book::factory()->create(['title' => 'Alfa', 'genre' => 'Ficção']);
        Book::factory()->create(['title' => 'Beta', 'genre' => 'Ficção']);
        Book::factory()->create(['title' => 'Gama', 'genre' => 'Infantil']);
        $this->actingAs(User::factory()->create());

        $this->get(route('books.index', ['genre' => 'Ficção']))
            ->assertSee('Alfa')->assertSee('Beta')->assertDontSee('Gama');
        $this->get(route('books.index', ['genre' => 'Ficção', 'search' => 'Alfa']))
            ->assertSee('Alfa')->assertDontSee('Beta')->assertDontSee('Gama');
    }

    public function test_genre_badge_color_and_default(): void
    {
        $this->assertSame('primary', Book::factory()->make(['genre' => 'Ficção'])->genreColor());
        $this->assertSame('secondary', Book::factory()->make(['genre' => 'Culinária'])->genreColor());
    }

    public function test_valid_cover_upload_is_saved(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())
            ->post(route('books.store'), $this->payload(['cover' => UploadedFile::fake()->image('c.jpg', 200, 300)]))
            ->assertSessionHasNoErrors();

        $book = Book::firstOrFail();
        $this->assertNotNull($book->cover_path);
        Storage::disk('public')->assertExists($book->cover_path);
    }

    public function test_invalid_cover_is_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('books.store'), $this->payload(['cover' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('cover');
        $this->post(route('books.store'), $this->payload(['cover' => UploadedFile::fake()->image('big.jpg')->size(3000)]))
            ->assertSessionHasErrors('cover');
        $this->assertSame(0, Book::count());
    }

    public function test_replacing_and_deleting_book_removes_old_cover(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post(route('books.store'), $this->payload(['cover' => UploadedFile::fake()->image('a.png')]));
        $book = Book::firstOrFail();
        $old = $book->cover_path;

        $this->put(route('books.update', $book), $this->payload(['cover' => UploadedFile::fake()->image('b.png')]));
        Storage::disk('public')->assertMissing($old);
        $new = $book->fresh()->cover_path;
        Storage::disk('public')->assertExists($new);

        $this->delete(route('books.destroy', $book));
        Storage::disk('public')->assertMissing($new);
    }

    public function test_placeholder_shown_without_cover(): void
    {
        Book::factory()->create();
        $this->actingAs(User::factory()->create())->get(route('books.index'))->assertSee('book-cover-ph', false);
    }

    public function test_sidebar_links_and_static_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('books.index'))->assertSee('Início')->assertSee('Configurações')->assertSee('Sobre');
        $this->get(route('settings'))->assertOk();
        $this->get(route('about'))->assertOk();
    }
}
