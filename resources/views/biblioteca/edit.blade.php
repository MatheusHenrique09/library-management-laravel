@extends('layouts.app')

@section('title', 'Editar Livro')

@section('content')
<div class="container my-5" style="max-width: 700px;">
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
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h3 class="fw-bold mb-0 text-dark">Editar Livro</h3>
                <a href="{{ route('bibliotecas-index') }}" class="btn btn-outline-secondary btn-sm rounded-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
            </div>

            <form action="{{ route('bibliotecas-update', ['id' => $bibliotecas->id]) }}" method="POST" id="form">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nome" class="form-label fw-medium text-secondary">Nome do Livro</label>
                    <input type="text" class="form-control bg-light @error('nome') is-invalid @enderror" id="nome" name="nome" value="{{ old('nome', $bibliotecas->nome) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="categoria" class="form-label fw-medium text-secondary">Categoria</label>
                        <input type="text" class="form-control bg-light @error('categoria') is-invalid @enderror" id="categoria" name="categoria" value="{{ old('categoria', $bibliotecas->categoria) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="ano_publicacao" class="form-label fw-medium text-secondary">Ano de Publicação</label>
                        <input type="number" class="form-control bg-light @error('ano_publicacao') is-invalid @enderror" id="ano_publicacao" name="ano_publicacao" value="{{ old('ano_publicacao', $bibliotecas->ano_publicacao) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="valor" class="form-label fw-medium text-secondary">Preço (R$)</label>
                    <input type="text" class="form-control bg-light @error('valor') is-invalid @enderror" id="valor" name="valor" value="{{ old('valor', number_format($bibliotecas->valor, 2, ',', '.')) }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="bi bi-save me-1"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('form').addEventListener('submit', function() {
        var valorInput = document.getElementById('valor');
        // Remove pontos de milhar e troca vírgula por ponto decimal para salvar corretamente no banco
        valorInput.value = valorInput.value.replace(/\./g, '').replace(',', '.');
    });
</script>
@endsection
