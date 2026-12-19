<?php $__env->startSection('title', 'Editar livro'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0 form-card">
            <div class="card-header py-3">
                <h1 class="h5 fw-bold mb-0"><i class="bi bi-book me-2"></i>Editar Livro</h1>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('books.update', $book)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <?php echo $__env->make('books._form', ['book' => $book], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="mt-4 text-end">
                        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/books/edit.blade.php ENDPATH**/ ?>