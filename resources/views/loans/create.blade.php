@extends('layouts.app')

@section('title', 'Novo empréstimo')

@section('content')
<div class="row justify-content-center"><div class="col-xl-8">
<div class="card shadow-sm border-0 form-card">
    <div class="card-header py-3"><h1 class="h5 fw-bold mb-0"><i class="bi bi-journal-plus me-2"></i>Novo empréstimo</h1></div>
    <div class="card-body">
        @if($books->isEmpty() || $customers->isEmpty())
            <p class="mb-0 text-muted">
                @if($customers->isEmpty()) Cadastre ao menos um <a href="{{ route('customers.create') }}">cliente</a>. @endif
                @if($books->isEmpty()) Não há livros com exemplares disponíveis. @endif
            </p>
        @else
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">Cliente</label>
                    <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Selecione...</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected((int) old('customer_id', $selectedCustomer) === $c->id)>{{ $c->name }} — {{ $c->email }}</option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="book_id" class="form-label">Livro</label>
                    <select id="book_id" name="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                        <option value="">Selecione...</option>
                        @foreach($books as $b)
                            <option value="{{ $b->id }}" @selected((int) old('book_id', $selectedBook) === $b->id)>{{ $b->title }} ({{ $b->copies }} disp.)</option>
                        @endforeach
                    </select>
                    @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="due_at" class="form-label">Devolver até</label>
                    <input type="date" id="due_at" name="due_at" min="{{ today()->toDateString() }}" max="{{ today()->addDays(90)->toDateString() }}"
                           class="form-control @error('due_at') is-invalid @enderror" value="{{ old('due_at', today()->addDays(\App\Models\Loan::DEFAULT_DAYS)->toDateString()) }}" required>
                    @error('due_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Registrar empréstimo</button>
            </div>
        </form>
        @endif
    </div>
</div>
</div></div>
@endsection
