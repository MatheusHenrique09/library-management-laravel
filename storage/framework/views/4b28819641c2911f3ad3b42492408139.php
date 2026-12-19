<div class="d-flex flex-column h-100">
    <a class="brand fw-bold px-3 py-4 text-white text-decoration-none d-flex align-items-center gap-2" href="<?php echo e(route('books.index')); ?>">
        <i class="bi bi-book-half text-info fs-2"></i> <span class="lh-sm">Library<br>Management</span>
    </a>

    <nav class="nav flex-column px-2 gap-1">
        <a class="nav-link <?php echo e(request()->routeIs('books.index') ? 'active' : ''); ?>" href="<?php echo e(route('books.index')); ?>">
            <i class="bi bi-house-door-fill me-2"></i> Início
        </a>
        <a class="nav-link <?php echo e(request()->routeIs('books.create', 'books.edit') ? 'active' : ''); ?>" href="<?php echo e(route('books.index')); ?>#catalogo">
            <i class="bi bi-book me-2"></i> Livros
        </a>
        <a class="nav-link <?php echo e(request()->routeIs('loans.*') ? 'active' : ''); ?>" href="<?php echo e(route('loans.index')); ?>">
            <i class="bi bi-arrow-left-right me-2"></i> Empréstimos
        </a>
        <a class="nav-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>" href="<?php echo e(route('customers.index')); ?>">
            <i class="bi bi-people-fill me-2"></i> Clientes
        </a>
        <a class="nav-link <?php echo e(request()->routeIs('settings') ? 'active' : ''); ?>" href="<?php echo e(route('settings')); ?>">
            <i class="bi bi-gear-fill me-2"></i> Configurações
        </a>
        <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">
            <i class="bi bi-info-circle-fill me-2"></i> Sobre
        </a>
    </nav>

    <div class="mt-auto p-3 border-top border-secondary-subtle">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="avatar"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></div>
            <div class="lh-sm overflow-hidden">
                <div class="fw-semibold text-truncate"><?php echo e(auth()->user()->name); ?></div>
                <small class="text-white-50"><?php echo e(auth()->user()->isAdmin() ? 'Administrador' : 'Funcionário'); ?></small>
            </div>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Sair
            </button>
        </form>
    </div>
</div>
<?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/layouts/partials/nav.blade.php ENDPATH**/ ?>