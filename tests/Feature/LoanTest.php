<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    private function login(bool $admin = false): User
    {
        $u = $admin ? User::factory()->admin()->create() : User::factory()->create();
        $this->actingAs($u);

        return $u;
    }

    public function test_customer_crud_and_cpf_normalization(): void
    {
        $this->login();
        $this->post(route('customers.store'), ['name' => 'Ana Silva', 'email' => 'ANA@x.com', 'phone' => '(11) 91234-5678', 'cpf' => '123.456.789-09'])
            ->assertSessionHasNoErrors();
        $c = Customer::firstOrFail();
        $this->assertSame('ana@x.com', $c->email);
        $this->assertSame('12345678909', $c->cpf);
        $this->assertSame('***.456.789-**', $c->maskedCpf());

        $this->get(route('customers.index'))->assertSee('Ana Silva')->assertSee('***.456.789-**')->assertDontSee('12345678909');
    }

    public function test_customer_validation_and_unique_email(): void
    {
        $this->login();
        Customer::factory()->create(['email' => 'a@x.com']);
        $this->post(route('customers.store'), ['name' => '', 'email' => 'a@x.com', 'phone' => 'abc', 'cpf' => '123'])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'cpf']);
    }

    public function test_loan_decrements_copies_and_return_restores(): void
    {
        $this->login();
        $book = Book::factory()->create(['copies' => 2]);
        $customer = Customer::factory()->create();

        $this->post(route('loans.store'), ['book_id' => $book->id, 'customer_id' => $customer->id, 'due_at' => today()->addDays(7)->toDateString()])
            ->assertRedirect(route('loans.index'));
        $this->assertSame(1, $book->fresh()->copies);

        $loan = Loan::firstOrFail();
        $this->patch(route('loans.return', $loan))->assertSessionHasNoErrors();
        $this->assertSame(2, $book->fresh()->copies);
        $this->assertTrue($loan->fresh()->isReturned());

        $this->patch(route('loans.return', $loan)); // devolver de novo não soma exemplar
        $this->assertSame(2, $book->fresh()->copies);
    }

    public function test_cannot_loan_unavailable_book(): void
    {
        $this->login();
        $book = Book::factory()->unavailable()->create();
        $customer = Customer::factory()->create();

        $this->post(route('loans.store'), ['book_id' => $book->id, 'customer_id' => $customer->id, 'due_at' => today()->addDay()->toDateString()])
            ->assertSessionHasErrors('book_id');
        $this->assertSame(0, Loan::count());
        $this->assertSame(0, $book->fresh()->copies);
    }

    public function test_due_date_must_be_valid(): void
    {
        $this->login();
        $book = Book::factory()->create();
        $customer = Customer::factory()->create();
        $base = ['book_id' => $book->id, 'customer_id' => $customer->id];

        $this->post(route('loans.store'), $base + ['due_at' => today()->subDay()->toDateString()])->assertSessionHasErrors('due_at');
        $this->post(route('loans.store'), $base + ['due_at' => today()->addDays(91)->toDateString()])->assertSessionHasErrors('due_at');
    }

    public function test_index_shows_who_has_each_book_with_contact_and_status(): void
    {
        $this->login();
        $ana = Customer::factory()->create(['name' => 'Ana Silva', 'email' => 'ana@x.com']);
        $bia = Customer::factory()->create(['name' => 'Bia Costa']);
        Loan::factory()->overdue()->create(['customer_id' => $ana->id, 'book_id' => Book::factory()->create(['title' => 'Livro A'])->id]);
        Loan::factory()->returned()->create(['customer_id' => $bia->id, 'book_id' => Book::factory()->create(['title' => 'Livro B'])->id]);

        $this->get(route('loans.index'))->assertSee('Ana Silva')->assertSee('ana@x.com')->assertSee('Atrasado')->assertSee('Devolvido');
        $this->get(route('loans.index', ['status' => 'overdue']))->assertSee('Ana Silva')->assertDontSee('Bia Costa');
        $this->get(route('loans.index', ['status' => 'returned']))->assertSee('Bia Costa')->assertDontSee('Ana Silva');
        $this->get(route('loans.index', ['search' => 'Bia']))->assertSee('Livro B')->assertDontSee('Livro A');
    }

    public function test_filter_by_book_and_customer_history(): void
    {
        $this->login();
        $loan = Loan::factory()->create();
        Loan::factory()->create();

        $this->get(route('loans.index', ['book' => $loan->book_id]))->assertSee($loan->customer->name)->assertDontSee(Loan::where('id', '!=', $loan->id)->first()->customer->name);
        $this->get(route('customers.show', $loan->customer))->assertOk()->assertSee($loan->book->title);
    }

    public function test_cannot_delete_book_or_customer_with_loans(): void
    {
        $this->login(true);
        $loan = Loan::factory()->create();

        $this->delete(route('books.destroy', $loan->book))->assertSessionHasErrors('book');
        $this->delete(route('customers.destroy', $loan->customer))->assertSessionHasErrors('customer');
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseCount('customers', 1);
    }

    public function test_employee_cannot_delete_customer_and_guest_is_redirected(): void
    {
        $c = Customer::factory()->create();
        $this->get(route('loans.index'))->assertRedirect(route('login'));
        $this->get(route('customers.index'))->assertRedirect(route('login'));

        $this->login();
        $this->delete(route('customers.destroy', $c))->assertForbidden();
    }
}
