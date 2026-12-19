@extends('layouts.app')

@section('title', 'Empréstimos')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-6"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#1d4ed8"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div><div class="text-muted small">Em andamento</div><div class="h3 fw-bold mb-0" id="stat-open">{{ $counts['open'] }}</div></div></div></div></div>
    <div class="col-6"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#dc2626"><i class="bi bi-exclamation-lg"></i></div>
        <div><div class="text-muted small">Atrasados</div><div class="h3 fw-bold mb-0" id="stat-overdue">{{ $counts['overdue'] }}</div></div></div></div></div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="{{ route('loans.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md"><h1 class="h5 fw-bold mb-0"><i class="bi bi-arrow-left-right me-2"></i>Empréstimos</h1></div>
            <div class="col-12 col-md-4">
                <input type="search" name="search" maxlength="100" class="form-control form-control-sm" placeholder="Cliente ou livro..." value="{{ $search }}">
            </div>
            <div class="col-12 col-md-auto">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Situação">
                    <option value="">Todas as situações</option>
                    <option value="open" @selected($status === 'open')>Em dia</option>
                    <option value="overdue" @selected($status === 'overdue')>Atrasados</option>
                    <option value="returned" @selected($status === 'returned')>Devolvidos</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                @if($search !== '' || $status !== '' || request('book')) <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-secondary">Limpar</a> @endif
                <a href="{{ route('loans.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Novo Empréstimo</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Livro</th><th>Cliente</th><th>Contato</th><th>Retirada</th><th>Prazo</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td><strong>{{ $loan->book->title }}</strong><br><small class="text-muted">{{ $loan->book->author }}</small></td>
                    <td><a href="{{ route('customers.show', $loan->customer) }}" class="fw-semibold text-decoration-none">{{ $loan->customer->name }}</a></td>
                    <td><small>{{ $loan->customer->email }}<br>{{ $loan->customer->phone }}</small></td>
                    <td>{{ $loan->loaned_at->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_at->format('d/m/Y') }}</td>
                    <td>@include('loans._status')</td>
                    <td class="text-end">@unless($loan->isReturned())
                        <form action="{{ route('loans.return', $loan) }}" method="POST" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success" title="Registrar devolução"><i class="bi bi-box-arrow-in-down me-1"></i>Devolver</button></form>
                    @endunless</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Nenhum empréstimo encontrado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($loans->hasPages()) <div class="card-footer bg-white py-3">{{ $loans->links() }}</div> @endif
</div>
@endsection
