@extends('layouts.app')

@section('title', 'Configurações')

@section('content')
<div class="row justify-content-center"><div class="col-xl-8">
<div class="card shadow-sm border-0 form-card">
    <div class="card-header py-3"><h1 class="h5 fw-bold mb-0"><i class="bi bi-gear-fill me-2"></i>Configurações</h1></div>
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="avatar" style="width:56px;height:56px;font-size:1.4rem;color:#fff">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="h5 mb-0">{{ auth()->user()->name }}</div>
                <span class="badge badge-genre {{ auth()->user()->isAdmin() ? 'badge-genre-purple' : 'badge-genre-primary' }}">{{ auth()->user()->isAdmin() ? 'Administrador' : 'Funcionário' }}</span>
            </div>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">E-mail</dt><dd class="col-sm-9">{{ auth()->user()->email }}</dd>
            <dt class="col-sm-3">Permissões</dt>
            <dd class="col-sm-9 mb-0">Consultar, cadastrar e editar livros{{ auth()->user()->isAdmin() ? ' e excluir livros' : '' }}.</dd>
        </dl>
    </div>
</div>
</div></div>
@endsection
