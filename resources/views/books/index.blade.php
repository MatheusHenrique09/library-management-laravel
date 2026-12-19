@extends('layouts.app')

@section('title', 'Acervo')

@section('content')
<section class="hero mb-4">
    <p class="h4 mb-0">Bem-vindo ao</p>
    <h2 class="display-6 fw-bold">Library <span>Management!</span></h2>
    <p class="mb-3">Gerencie seu acervo de livros de forma simples e eficiente.</p>
    <a href="#catalogo" class="btn btn-primary"><i class="bi bi-book me-1"></i> Explorar Catálogo <i class="bi bi-arrow-right ms-1"></i></a>
</section>

@php
    $cards = [
        ['Total de Livros', $stats['total'], 'bi-book-fill', 'primary', 'stat-total'],
        ['Disponíveis', $stats['available'], 'bi-check-lg', 'success', 'stat-available'],
        ['Indisponíveis', $stats['unavailable'], 'bi-x-lg', 'danger', 'stat-unavailable'],
        ['Gêneros', $stats['genres'], 'bi-grid-fill', 'purple', 'stat-genres'],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach($cards as [$label, $value, $icon, $color, $id])
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: {{ ['primary' => '#1d4ed8', 'success' => '#16a34a', 'danger' => '#dc2626', 'purple' => '#6d28d9'][$color] }}"><i class="bi {{ $icon }}"></i></div>
                    <div><div class="text-muted small">{{ $label }}</div><div class="h3 fw-bold mb-0" id="{{ $id }}">{{ $value }}</div></div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm border-0" id="catalogo">
    <div class="card-header bg-white py-3">
        {{-- Filtra a página enquanto digita; Enter/Buscar procura em todo o acervo --}}
        <form action="{{ route('books.index') }}" method="GET" class="row g-2">
            <div class="col-12 col-md">
                <input type="search" id="live-search" name="search" maxlength="100" class="form-control form-control-sm"
                       placeholder="Buscar por título, autor, ISBN ou gênero..." value="{{ $search }}" autocomplete="off">
            </div>
            <div class="col-12 col-md-auto">
                <select name="genre" class="form-select form-select-sm" aria-label="Filtrar por gênero" onchange="this.form.submit()">
                    <option value="">Todos os Gêneros</option>
                    @foreach($genres as $g)
                        <option value="{{ $g }}" @selected($g === $genre)>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                @if($search !== '' || $genre !== '')
                    <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">Limpar</a>
                @endif
                <a class="btn btn-sm btn-primary" href="{{ route('books.create') }}"><i class="bi bi-plus-lg me-1"></i> Novo Livro</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="books-table">
            <thead class="table-light">
                <tr>
                    <th>Capa</th><th>Título</th><th>Autor</th><th>ISBN</th><th>Gênero</th>
                    <th>Ano</th><th>Exemplares</th><th>Disponibilidade</th><th>Preço</th><th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr data-search="{{ mb_strtolower($book->title.' '.$book->author.' '.$book->isbn.' '.$book->genre) }}">
                        <td>
                            @if($book->coverUrl())
                                <img src="{{ $book->coverUrl() }}" alt="Capa de {{ $book->title }}" class="book-cover">
                            @else
                                <div class="book-cover-ph" title="Sem capa"><i class="bi bi-book"></i></div>
                            @endif
                        </td>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td><small class="text-muted">{{ $book->isbn }}</small></td>
                        <td><span class="badge badge-genre badge-genre-{{ $book->genreColor() }}">{{ $book->genre }}</span></td>
                        <td>{{ $book->publication_year }}</td>
                        <td>{{ $book->copies }}</td>
                        <td>
                            @if($book->isAvailable())
                                <span class="badge badge-genre badge-genre-success"><i class="bi bi-check-circle-fill me-1"></i>Disponível</span>
                            @else
                                <span class="badge badge-genre badge-genre-danger"><i class="bi bi-x-circle-fill me-1"></i>Indisponível</span>
                            @endif
                        </td>
                        <td>R$ {{ number_format((float) $book->price, 2, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('loans.index', ['book' => $book->id]) }}" class="btn btn-sm btn-outline-secondary me-1" title="Ver empréstimos" aria-label="Ver empréstimos"><i class="bi bi-people"></i></a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary me-1" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                            @can('delete', $book)
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Deseja excluir este livro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center py-5 text-muted">
                        {{ ($search !== '' || $genre !== '') ? 'Nenhum livro encontrado para esse filtro.' : 'Nenhum livro cadastrado ainda.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
        <div class="card-footer bg-white py-3">{{ $books->links() }}</div>
    @endif
    <div class="card-footer bg-white small text-muted">Mostrando {{ $books->firstItem() ?? 0 }} a {{ $books->lastItem() ?? 0 }} de {{ $books->total() }} livros</div>
</div>

<script>
    document.getElementById('live-search').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('#books-table tbody tr[data-search]').forEach((tr) => {
            tr.hidden = q !== '' && !tr.dataset.search.includes(q);
        });
    });
</script>
@endsection
