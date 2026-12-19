<?php $__env->startSection('title', 'Clientes'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="<?php echo e(route('customers.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md"><h1 class="h5 fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Clientes</h1></div>
            <div class="col-12 col-md-5">
                <input type="search" name="search" maxlength="100" class="form-control form-control-sm" placeholder="Buscar por nome, e-mail ou telefone..." value="<?php echo e($search); ?>">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                <?php if($search !== ''): ?> <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-sm btn-outline-secondary">Limpar</a> <?php endif; ?>
                <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Novo Cliente</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>CPF</th><th>Livros em posse</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('customers.show', $c)); ?>" class="fw-bold text-decoration-none"><?php echo e($c->name); ?></a></td>
                    <td><?php echo e($c->email); ?></td>
                    <td><?php echo e($c->phone); ?></td>
                    <td><small class="text-muted"><?php echo e($c->maskedCpf() ?? '—'); ?></small></td>
                    <td><?php echo e($c->active_loans_count); ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?php echo e(route('loans.create', ['customer' => $c->id])); ?>" class="btn btn-sm btn-outline-success me-1" title="Novo empréstimo" aria-label="Novo empréstimo"><i class="bi bi-journal-plus"></i></a>
                        <a href="<?php echo e(route('customers.show', $c)); ?>" class="btn btn-sm btn-outline-secondary me-1" title="Histórico" aria-label="Histórico"><i class="bi bi-clock-history"></i></a>
                        <a href="<?php echo e(route('customers.edit', $c)); ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <form action="<?php echo e(route('customers.destroy', $c)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este cliente?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger" title="Excluir" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center py-5 text-muted"><?php echo e($search !== '' ? 'Nenhum cliente encontrado.' : 'Nenhum cliente cadastrado ainda.'); ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($customers->hasPages()): ?> <div class="card-footer bg-white py-3"><?php echo e($customers->links()); ?></div> <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/customers/index.blade.php ENDPATH**/ ?>