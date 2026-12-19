@extends('layouts.app')

@section('title', 'Cadastrar novo livro')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0 form-card">
            <div class="card-header py-3">
                <h1 class="h5 fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Cadastrar livro</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    

                    @include('books._form', ['book' => null])

                    <div class="mt-4 text-end">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Salvar livro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
