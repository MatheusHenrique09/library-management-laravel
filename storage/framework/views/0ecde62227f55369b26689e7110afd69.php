<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Painel'); ?> · Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --ps-navy: #0b1b3a; --ps-blue: #1d4ed8; }
        body { background: #eef2fb; }
        .bg-navy { background: var(--ps-navy) !important; }
        .btn-primary { --bs-btn-bg: var(--ps-blue); --bs-btn-border-color: var(--ps-blue); --bs-btn-hover-bg: #1e40af; --bs-btn-hover-border-color: #1e40af; }
        .sidebar { width: 250px; flex-shrink: 0; height: 100vh; position: sticky; top: 0; background: linear-gradient(180deg, #0b1b3a, #0a2a63); color: #fff; }
        .sidebar .nav-link, .offcanvas .nav-link { color: #cbd5e1; border-radius: .6rem; padding: .65rem .9rem; }
        .sidebar .nav-link:hover, .offcanvas .nav-link:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .sidebar .nav-link.active, .offcanvas .nav-link.active { background: var(--ps-blue); color: #fff; box-shadow: 0 0 0 1px rgba(96,165,250,.5); }
        .sidebar { overflow: hidden; }
        .brand { font-size: 1.15rem; min-width: 0; }
        .form-card .card-header { background: var(--ps-navy); color: #fff; border: 0; }
        .form-card .form-label { font-weight: 600; }
        .form-card .input-group-text { background: #f8fafc; color: #475569; }
        .dropzone { border: 2px dashed #94a3b8; border-radius: .75rem; background: #f8fafc; padding: 1rem 1.25rem; cursor: pointer; transition: .15s; }
        .dropzone.drag, .dropzone:hover { border-color: var(--ps-blue); background: #eff6ff; }
        .dropzone .book-cover, .dropzone .book-cover-ph { width: 64px; height: 90px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--ps-blue); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
        .hero { border-radius: 1rem; color: #fff; background: #0b1b3a url('<?php echo e(asset('images/banner.svg')); ?>') right center / cover no-repeat; padding: 2rem; }
        .hero h2 span { color: #38bdf8; }
        .stat-card { border: 0; border-radius: 1rem; }
        .stat-icon { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.5rem; flex-shrink: 0; }
        .book-cover { width: 40px; height: 56px; object-fit: cover; border-radius: 4px; }
        .book-cover-ph { width: 40px; height: 56px; border-radius: 4px; background: #e2e8f0; color: #64748b; display: flex; align-items: center; justify-content: center; }
        .badge-genre { border-radius: 2rem; font-weight: 500; padding: .4em .8em; }
        .badge-genre-primary { background: #dbeafe; color: #1d4ed8; }
        .badge-genre-success { background: #dcfce7; color: #15803d; }
        .badge-genre-purple { background: #ede9fe; color: #6d28d9; }
        .badge-genre-warning { background: #fef3c7; color: #b45309; }
        .badge-genre-info { background: #cffafe; color: #0e7490; }
        .badge-genre-danger { background: #fee2e2; color: #b91c1c; }
        .badge-genre-teal { background: #ccfbf1; color: #0f766e; }
        .badge-genre-dark { background: #e2e8f0; color: #334155; }
        .badge-genre-secondary { background: #f1f5f9; color: #475569; }
    </style>
</head>
<body>

    
    <nav class="navbar navbar-dark bg-navy d-lg-none sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Abrir menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="navbar-brand mb-0 fw-bold"><i class="bi bi-book me-1"></i> Biblioteca</span>
            <span></span>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start bg-navy text-white" tabindex="-1" id="mobileMenu" style="--bs-offcanvas-width: 260px;">
        <?php echo $__env->make('layouts.partials.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <div class="d-flex">
        
        <aside class="sidebar d-none d-lg-block">
            <?php echo $__env->make('layouts.partials.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </aside>

        <main class="flex-grow-1 p-3 p-lg-4" style="min-width: 0;">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger" role="alert">
                    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Corrija os campos abaixo:</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/layouts/app.blade.php ENDPATH**/ ?>