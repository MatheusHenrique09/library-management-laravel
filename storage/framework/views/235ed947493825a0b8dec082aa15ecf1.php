<?php $__env->startSection('title', 'Editar livro'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold mb-0"><i class="bi bi-pencil me-2"></i>Editar livro</h1>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('books.update', $book)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <?php echo $__env->make('books._form', ['book' => $book], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="mt-4 text-end">
                        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/proj/library-v2/resources/views/books/edit.blade.php ENDPATH**/ ?>