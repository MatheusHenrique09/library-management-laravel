<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Customer;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $f = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:open,overdue,returned'],
            'book' => ['nullable', 'integer'],
        ]);
        $search = trim($f['search'] ?? '');
        $status = $f['status'] ?? '';

        $loans = Loan::with(['book', 'customer'])
            ->status($status)
            ->when($f['book'] ?? null, fn ($q, $id) => $q->where('book_id', $id))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $q->whereHas('customer', fn ($c) => $c->search($search))
                    ->orWhereHas('book', fn ($b) => $b->search($search));
            }))
            ->orderByRaw('returned_at is null desc')
            ->orderBy('due_at')->orderBy('id')
            ->paginate(10)->withQueryString();

        $counts = [
            'open' => Loan::active()->count(),
            'overdue' => Loan::overdue()->count(),
        ];

        return view('loans.index', compact('loans', 'search', 'status', 'counts'));
    }

    public function create(Request $request): View
    {
        return view('loans.create', [
            'books' => Book::available()->orderBy('title')->get(['id', 'title', 'author', 'copies']),
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'email']),
            'selectedBook' => $request->integer('book') ?: null,
            'selectedCustomer' => $request->integer('customer') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'due_at' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(90)->toDateString()],
        ], [
            'due_at.after_or_equal' => 'O prazo não pode ser anterior a hoje.',
            'due_at.before_or_equal' => 'O prazo máximo é de 90 dias.',
        ]);

        DB::transaction(function () use ($data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if (! $book->isAvailable()) {
                throw ValidationException::withMessages(['book_id' => 'Este livro não tem exemplares disponíveis.']);
            }

            $book->decrement('copies');
            Loan::create($data + ['loaned_at' => today()]);
        });

        return redirect()->route('loans.index')->with('success', 'Empréstimo registrado com sucesso!');
    }

    public function return(Loan $loan): RedirectResponse
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->isReturned()) {
                return;
            }

            $loan->update(['returned_at' => today()]);
            $loan->book()->increment('copies');
        });

        return back()->with('success', 'Devolução registrada com sucesso!');
    }
}
