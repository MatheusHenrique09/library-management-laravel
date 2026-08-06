@extends('layouts.app')

@section('title', 'Novo Livro')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0 text-dark">Cadastrar Novo Livro</h3>
                <a href="{{ route('bibliotecas-index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
            </div>

            <!-- Exibição de Erros de Validação -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <strong class="d-block mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Por favor, corrija os erros abaixo:</strong>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('bibliotecas-store') }}" method="POST" id="form">
                        @csrf

                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold text-secondary">Título do Livro</label>
                            <input type="text" class="form-control bg-light @error('nome') is-invalid @enderror" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Ex: O Senhor dos Anéis" required>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label fw-semibold text-secondary">Categoria</label>
                            <input type="text" class="form-control bg-light @error('categoria') is-invalid @enderror" id="categoria" name="categoria" value="{{ old('categoria') }}" placeholder="Ex: Fantasia, Ficção Científica..." required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ano_publicacao" class="form-label fw-semibold text-secondary">Ano de Publicação</label>
                                <input type="number" class="form-control bg-light @error('ano_publicacao') is-invalid @enderror" id="ano_publicacao" name="ano_publicacao" value="{{ old('ano_publicacao') }}" placeholder="Ex: 1954" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="valor" class="form-label fw-semibold text-secondary">Preço (R$)</label>
                                <input type="text" class="form-control bg-light @error('valor') is-invalid @enderror" id="valor" name="valor" value="{{ old('valor') }}" placeholder="Ex: 59,90" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                <i class="bi bi-save me-2"></i> Salvar Livro
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('form').addEventListener('submit', function() {
        var valorInput = document.getElementById('valor');
        valorInput.value = valorInput.value.replace(/\./g, '').replace(',', '.');
    });
</script>
@endsection
