@extends('layouts.app')

@section('title', 'Acervo de Livros')

@section('content')
<div class="container my-5">
    <!-- Banner Principal -->
    <div class="card border-0 shadow-sm overflow-hidden mb-4 rounded-4">
        <img src="{{ asset('img/10a37154-27fa-41a1-bffd-bf108541f67f.webp') }}"
             alt="Capa Biblioteca"
             class="card-img-top img-fluid"
             style="height: 220px; object-fit: cover;"
             onerror="this.style.display='none'">
        <div class="card-body p-4 bg-white">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h2 class="fw-bold mb-1 text-dark">Acervo da Biblioteca</h2>
                    <p class="text-muted mb-0">Gerencie os livros cadastrados na plataforma</p>
                </div>
                <a href="{{ route('bibliotecas-create') }}" class="btn btn-success btn-lg px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Novo Livro
                </a>
            </div>
        </div>
    </div>

    <!-- Mensagens de Feedback de Sucesso -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Mensagens de Feedback de Erro -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Barra de Pesquisa e Tabela -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4 ms-auto">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" class="form-control bg-light border-start-0 ps-0" placeholder="Pesquisar nesta página..." id="pesquisar" onkeyup="filterTable()">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-secondary fw-semibold">#</th>
                            <th scope="col" class="text-secondary fw-semibold">Nome</th>
                            <th scope="col" class="text-secondary fw-semibold">Categoria</th>
                            <th scope="col" class="text-secondary fw-semibold">Ano</th>
                            <th scope="col" class="text-secondary fw-semibold">Preço</th>
                            <th scope="col" class="text-secondary fw-semibold text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="livrosTabela">
                        @forelse ($bibliotecas as $livro)
                            <tr>
                                <td class="fw-bold text-muted">{{ $livro->id }}</td>
                                <td class="fw-semibold text-dark">{{ $livro->nome }}</td>
                                <td class="text-muted"><span class="badge bg-light text-dark border">{{ $livro->categoria }}</span></td>
                                <td class="text-muted">{{ $livro->ano_publicacao }}</td>
                                <td class="fw-bold text-success">R$ {{ number_format($livro->valor, 2, ',', '.') }}</td>
                                <td class="text-end">
                                    <div class="btn-group gap-2">
                                        <a href="{{ route('bibliotecas-edit', ['id' => $livro->id]) }}" class="btn btn-outline-primary btn-sm rounded-2">
                                            <i class="bi bi-pencil me-1"></i> Editar
                                        </a>
                                        <form action="{{ route('bibliotecas-destroy', ['id' => $livro->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir o livro «{{ $livro->nome }}»?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-2">
                                                <i class="bi bi-trash me-1"></i> Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Nenhum livro cadastrado até o momento.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Links de Paginação do Laravel -->
            @if(method_exists($bibliotecas, 'links'))
                <div class="d-flex justify-content-center mt-4">
                    {{ $bibliotecas->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function filterTable() {
        let input = document.getElementById('pesquisar').value.toLowerCase();
        let table = document.getElementById('livrosTabela');
        let rows = table.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            let cells = rows[i].getElementsByTagName('td');
            let found = false;

            if (cells.length > 1) {
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j]) {
                        if (cells[j].innerText.toLowerCase().indexOf(input) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                rows[i].style.display = found ? "" : "none";
            }
        }
    }
</script>
@endsection
