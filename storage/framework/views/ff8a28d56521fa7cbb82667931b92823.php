<?php $__env->startSection('title', 'Acervo'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero mb-4">
    <p class="h4 mb-0">Bem-vindo ao</p>
    <h2 class="display-6 fw-bold">Library <span>Management!</span></h2>
    <p class="mb-3">Gerencie seu acervo de livros de forma simples e eficiente.</p>
    <a href="#catalogo" class="btn btn-primary"><i class="bi bi-book me-1"></i> Explorar Catálogo <i class="bi bi-arrow-right ms-1"></i></a>
</section>

<?php
    $cards = [
        ['Total de Livros', $stats['total'], 'bi-book-fill', 'primary', 'stat-total'],
        ['Disponíveis', $stats['available'], 'bi-check-lg', 'success', 'stat-available'],
        ['Indisponíveis', $stats['unavailable'], 'bi-x-lg', 'danger', 'stat-unavailable'],
        ['Gêneros', $stats['genres'], 'bi-grid-fill', 'purple', 'stat-genres'],
    ];
?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $color, $id]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: <?php echo e(['primary' => '#1d4ed8', 'success' => '#16a34a', 'danger' => '#dc2626', 'purple' => '#6d28d9'][$color]); ?>"><i class="bi <?php echo e($icon); ?>"></i></div>
                    <div><div class="text-muted small"><?php echo e($label); ?></div><div class="h3 fw-bold mb-0" id="<?php echo e($id); ?>"><?php echo e($value); ?></div></div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card shadow-sm border-0" id="catalogo">
    <div class="card-header bg-white py-3">
        
        <form action="<?php echo e(route('books.index')); ?>" method="GET" class="row g-2">
            <div class="col-12 col-md">
                <input type="search" id="live-search" name="search" maxlength="100" class="form-control form-control-sm"
                       placeholder="Buscar por título, autor, ISBN ou gênero..." value="<?php echo e($search); ?>" autocomplete="off">
            </div>
            <div class="col-12 col-md-auto">
                <select name="genre" class="form-select form-select-sm" aria-label="Filtrar por gênero" onchange="this.form.submit()">
                    <option value="">Todos os Gêneros</option>
                    <?php $__currentLoopData = $genres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($g); ?>" <?php if($g === $genre): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Buscar</button>
                <?php if($search !== '' || $genre !== ''): ?>
                    <a href="<?php echo e(route('books.index')); ?>" class="btn btn-sm btn-outline-secondary">Limpar</a>
                <?php endif; ?>
                <a class="btn btn-sm btn-primary" href="<?php echo e(route('books.create')); ?>"><i class="bi bi-plus-lg me-1"></i> Novo Livro</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="books-table">
            <thead class="table-light">
                <tr>
                    <th>Capa</th><th>Título</th><th>Autor</th><th>ISBN</th><th>Gênero</th>
                    <th>Ano</th><th>Exemplares</th><th>Disponibilidade</th><th>Preço</th><th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-search="<?php echo e(mb_strtolower($book->title.' '.$book->author.' '.$book->isbn.' '.$book->genre)); ?>">
                        <td>
                            <?php if($book->coverUrl()): ?>
                                <img src="<?php echo e($book->coverUrl()); ?>" alt="Capa de <?php echo e($book->title); ?>" class="book-cover">
                            <?php else: ?>
                                <div class="book-cover-ph" title="Sem capa"><i class="bi bi-book"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo e($book->title); ?></strong></td>
                        <td><?php echo e($book->author); ?></td>
                        <td><small class="text-muted"><?php echo e($book->isbn); ?></small></td>
                        <td><span class="badge badge-genre badge-genre-<?php echo e($book->genreColor()); ?>"><?php echo e($book->genre); ?></span></td>
                        <td><?php echo e($book->publication_year); ?></td>
                        <td><?php echo e($book->copies); ?></td>
                        <td>
                            <?php if($book->isAvailable()): ?>
                                <span class="badge badge-genre badge-genre-success"><i class="bi bi-check-circle-fill me-1"></i>Disponível</span>
                            <?php else: ?>
                                <span class="badge badge-genre badge-genre-danger"><i class="bi bi-x-circle-fill me-1"></i>Indisponível</span>
                            <?php endif; ?>
                        </td>
                        <td>R$ <?php echo e(number_format((float) $book->price, 2, ',', '.')); ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?php echo e(route('loans.index', ['book' => $book->id])); ?>" class="btn btn-sm btn-outline-secondary me-1" title="Ver empréstimos" aria-label="Ver empréstimos"><i class="bi bi-people"></i></a>
                            <a href="<?php echo e(route('books.edit', $book)); ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $book)): ?>
                                <form action="<?php echo e(route('books.destroy', $book)); ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Deseja excluir este livro?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="10" class="text-center py-5 text-muted">
                        <?php echo e(($search !== '' || $genre !== '') ? 'Nenhum livro encontrado para esse filtro.' : 'Nenhum livro cadastrado ainda.'); ?>

                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($books->hasPages()): ?>
        <div class="card-footer bg-white py-3"><?php echo e($books->links()); ?></div>
    <?php endif; ?>
    <div class="card-footer bg-white small text-muted">Mostrando <?php echo e($books->firstItem() ?? 0); ?> a <?php echo e($books->lastItem() ?? 0); ?> de <?php echo e($books->total()); ?> livros</div>
</div>

<script>
    document.getElementById('live-search').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('#books-table tbody tr[data-search]').forEach((tr) => {
            tr.hidden = q !== '' && !tr.dataset.search.includes(q);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/books/index.blade.php ENDPATH**/ ?>