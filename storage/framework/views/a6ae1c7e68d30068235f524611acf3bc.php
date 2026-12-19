<?php $__env->startSection('title', 'Empréstimos'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-3">
    <div class="col-6"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#1d4ed8"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div><div class="text-muted small">Em andamento</div><div class="h3 fw-bold mb-0" id="stat-open"><?php echo e($counts['open']); ?></div></div></div></div></div>
    <div class="col-6"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#dc2626"><i class="bi bi-exclamation-lg"></i></div>
        <div><div class="text-muted small">Atrasados</div><div class="h3 fw-bold mb-0" id="stat-overdue"><?php echo e($counts['overdue']); ?></div></div></div></div></div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="<?php echo e(route('loans.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md"><h1 class="h5 fw-bold mb-0"><i class="bi bi-arrow-left-right me-2"></i>Empréstimos</h1></div>
            <div class="col-12 col-md-4">
                <input type="search" name="search" maxlength="100" class="form-control form-control-sm" placeholder="Cliente ou livro..." value="<?php echo e($search); ?>">
            </div>
            <div class="col-12 col-md-auto">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Situação">
                    <option value="">Todas as situações</option>
                    <option value="open" <?php if($status === 'open'): echo 'selected'; endif; ?>>Em dia</option>
                    <option value="overdue" <?php if($status === 'overdue'): echo 'selected'; endif; ?>>Atrasados</option>
                    <option value="returned" <?php if($status === 'returned'): echo 'selected'; endif; ?>>Devolvidos</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                <?php if($search !== '' || $status !== '' || request('book')): ?> <a href="<?php echo e(route('loans.index')); ?>" class="btn btn-sm btn-outline-secondary">Limpar</a> <?php endif; ?>
                <a href="<?php echo e(route('loans.create')); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Novo Empréstimo</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Livro</th><th>Cliente</th><th>Contato</th><th>Retirada</th><th>Prazo</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($loan->book->title); ?></strong><br><small class="text-muted"><?php echo e($loan->book->author); ?></small></td>
                    <td><a href="<?php echo e(route('customers.show', $loan->customer)); ?>" class="fw-semibold text-decoration-none"><?php echo e($loan->customer->name); ?></a></td>
                    <td><small><?php echo e($loan->customer->email); ?><br><?php echo e($loan->customer->phone); ?></small></td>
                    <td><?php echo e($loan->loaned_at->format('d/m/Y')); ?></td>
                    <td><?php echo e($loan->due_at->format('d/m/Y')); ?></td>
                    <td><?php echo $__env->make('loans._status', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                    <td class="text-end"><?php if (! ($loan->isReturned())): ?>
                        <form action="<?php echo e(route('loans.return', $loan)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="btn btn-sm btn-outline-success" title="Registrar devolução"><i class="bi bi-box-arrow-in-down me-1"></i>Devolver</button></form>
                    <?php endif; ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-5 text-muted">Nenhum empréstimo encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($loans->hasPages()): ?> <div class="card-footer bg-white py-3"><?php echo e($loans->links()); ?></div> <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/loans/index.blade.php ENDPATH**/ ?>