@extends('layouts.app')

@section('title', 'Editar livro')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0 form-card">
            <div class="card-header py-3">
                <h1 class="h5 fw-bold mb-0"><i class="bi bi-book me-2"></i>Editar Livro</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('books._form', ['book' => $book])

                    <div class="mt-4 text-end">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
