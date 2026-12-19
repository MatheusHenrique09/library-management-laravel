@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="{{ route('customers.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md"><h1 class="h5 fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Clientes</h1></div>
            <div class="col-12 col-md-5">
                <input type="search" name="search" maxlength="100" class="form-control form-control-sm" placeholder="Buscar por nome, e-mail ou telefone..." value="{{ $search }}">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                @if($search !== '') <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">Limpar</a> @endif
                <a href="{{ route('customers.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Novo Cliente</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>CPF</th><th>Livros em posse</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            @forelse($customers as $c)
                <tr>
                    <td><a href="{{ route('customers.show', $c) }}" class="fw-bold text-decoration-none">{{ $c->name }}</a></td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->phone }}</td>
                    <td><small class="text-muted">{{ $c->maskedCpf() ?? '—' }}</small></td>
                    <td>{{ $c->active_loans_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('loans.create', ['customer' => $c->id]) }}" class="btn btn-sm btn-outline-success me-1" title="Novo empréstimo" aria-label="Novo empréstimo"><i class="bi bi-journal-plus"></i></a>
                        <a href="{{ route('customers.show', $c) }}" class="btn btn-sm btn-outline-secondary me-1" title="Histórico" aria-label="Histórico"><i class="bi bi-clock-history"></i></a>
                        <a href="{{ route('customers.edit', $c) }}" class="btn btn-sm btn-outline-primary me-1" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        @if(auth()->user()->isAdmin())
                            <form action="{{ route('customers.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este cliente?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Excluir" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">{{ $search !== '' ? 'Nenhum cliente encontrado.' : 'Nenhum cliente cadastrado ainda.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages()) <div class="card-footer bg-white py-3">{{ $customers->links() }}</div> @endif
</div>
@endsection
