<?php $__env->startSection('title', 'Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center"><div class="col-xl-8">
<div class="card shadow-sm border-0 form-card">
    <div class="card-header py-3"><h1 class="h5 fw-bold mb-0"><i class="bi bi-gear-fill me-2"></i>Configurações</h1></div>
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="avatar" style="width:56px;height:56px;font-size:1.4rem;color:#fff"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></div>
            <div>
                <div class="h5 mb-0"><?php echo e(auth()->user()->name); ?></div>
                <span class="badge badge-genre <?php echo e(auth()->user()->isAdmin() ? 'badge-genre-purple' : 'badge-genre-primary'); ?>"><?php echo e(auth()->user()->isAdmin() ? 'Administrador' : 'Funcionário'); ?></span>
            </div>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">E-mail</dt><dd class="col-sm-9"><?php echo e(auth()->user()->email); ?></dd>
            <dt class="col-sm-3">Permissões</dt>
            <dd class="col-sm-9 mb-0">Consultar, cadastrar e editar livros<?php echo e(auth()->user()->isAdmin() ? ' e excluir livros' : ''); ?>.</dd>
        </dl>
    </div>
</div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/pages/settings.blade.php ENDPATH**/ ?>