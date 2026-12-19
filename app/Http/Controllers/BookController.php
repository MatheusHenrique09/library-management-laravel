<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'genre' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($filters['search'] ?? '');
        $genre = trim($filters['genre'] ?? '');

        $books = Book::search($search)
            ->genre($genre)
            ->orderBy('title')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Book::count(),
            'available' => Book::available()->count(),
            'unavailable' => Book::unavailable()->count(),
            'genres' => Book::distinct()->count('genre'),
        ];
        $genres = $this->genres();

        return view('books.index', compact('books', 'search', 'genre', 'stats', 'genres'));
    }

    public function create(): View
    {
        return view('books.create', ['genres' => $this->genres()]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Livro cadastrado com sucesso!');
    }

    public function edit(Book $book): View
    {
        return view('books.edit', ['book' => $book, 'genres' => $this->genres()]);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        if ($request->hasFile('cover')) {
            $this->deleteCover($book);
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Livro atualizado com sucesso!');
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete', $book); // verificado no servidor

        if ($book->loans()->exists()) {
            return back()->withErrors(['book' => 'Este livro possui histórico de empréstimos e não pode ser excluído.']);
        }

        $this->deleteCover($book);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livro removido com sucesso!');
    }

    private function genres()
    {
        return Book::query()->distinct()->orderBy('genre')->pluck('genre');
    }

    private function deleteCover(Book $book): void
    {
        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }
    }
}
