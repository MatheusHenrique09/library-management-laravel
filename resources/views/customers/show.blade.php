@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body d-flex flex-wrap align-items-center gap-3">
        <div class="avatar text-white" style="width:56px;height:56px;font-size:1.4rem">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</div>
        <div class="flex-grow-1">
            <h1 class="h5 fw-bold mb-1">{{ $customer->name }}</h1>
            <div class="text-muted small"><i class="bi bi-envelope me-1"></i>{{ $customer->email }} · <i class="bi bi-telephone me-1"></i>{{ $customer->phone }}@if($customer->maskedCpf()) · CPF {{ $customer->maskedCpf() }}@endif</div>
        </div>
        <a href="{{ route('loans.create', ['customer' => $customer->id]) }}" class="btn btn-primary"><i class="bi bi-journal-plus me-1"></i> Novo empréstimo</a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i> Editar</a>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3"><h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Histórico de empréstimos</h2></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Livro</th><th>Retirada</th><th>Prazo</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td><strong>{{ $loan->book->title }}</strong><br><small class="text-muted">{{ $loan->book->author }}</small></td>
                    <td>{{ $loan->loaned_at->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_at->format('d/m/Y') }}</td>
                    <td>@include('loans._status')</td>
                    <td class="text-end">@unless($loan->isReturned())
                        <form action="{{ route('loans.return', $loan) }}" method="POST" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success"><i class="bi bi-box-arrow-in-down me-1"></i>Devolver</button></form>
                    @endunless</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">Este cliente ainda não alugou nenhum livro.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($loans->hasPages()) <div class="card-footer bg-white py-3">{{ $loans->links() }}</div> @endif
</div>
@endsection
