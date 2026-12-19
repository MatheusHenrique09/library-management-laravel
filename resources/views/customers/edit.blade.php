@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
<div class="row justify-content-center"><div class="col-xl-8">
<div class="card shadow-sm border-0 form-card">
    <div class="card-header py-3"><h1 class="h5 fw-bold mb-0"><i class="bi bi-person-plus me-2"></i>Editar cliente</h1></div>
    <div class="card-body">
        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')
            @include('customers._form', ['customer' => $customer])
            <div class="mt-4 text-end">
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Salvar</button>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
