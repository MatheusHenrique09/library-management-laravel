<?php $__env->startSection('title', 'Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0"><div class="card-body">
    <h1 class="h4 fw-bold"><i class="bi bi-gear me-2"></i>Configurações</h1>
    <dl class="mb-0">
        <dt>Usuário</dt><dd><?php echo e(auth()->user()->name); ?> (<?php echo e(auth()->user()->email); ?>)</dd>
        <dt>Perfil</dt><dd class="mb-0"><?php echo e(auth()->user()->isAdmin() ? 'Administrador' : 'Funcionário'); ?></dd>
    </dl>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/proj/library-v2/resources/views/pages/settings.blade.php ENDPATH**/ ?>