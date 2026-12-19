
<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Título</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-book"></i></span><input type="text" id="title" name="title" maxlength="255" data-sanitize
               class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('title', $book?->title)); ?>" required></div>
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-4">
        <label for="genre" class="form-label">Gênero</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-grid-fill"></i></span><input type="text" id="genre" name="genre" list="genre-list" maxlength="100" data-sanitize
               class="form-control <?php $__errorArgs = ['genre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('genre', $book?->genre)); ?>" required></div>
        <datalist id="genre-list"><?php $__currentLoopData = ($genres ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
        <?php $__errorArgs = ['genre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label">Autor</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-person-fill"></i></span><input type="text" id="author" name="author" maxlength="255" data-sanitize
               class="form-control <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('author', $book?->author)); ?>" required></div>
        <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-upc"></i></span><input type="text" id="isbn" name="isbn" maxlength="17" inputmode="numeric" placeholder="978-85-359-0277-5"
               class="form-control <?php $__errorArgs = ['isbn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('isbn', $book?->isbn)); ?>" required></div>
        <div class="form-text">10 ou 13 dígitos. Hífens são aceitos.</div>
        <?php $__errorArgs = ['isbn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-4">
        <label for="publication_year" class="form-label">Ano de publicação</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-calendar3"></i></span><input type="number" id="publication_year" name="publication_year" min="1000" max="<?php echo e(now()->year + 1); ?>"
               class="form-control <?php $__errorArgs = ['publication_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('publication_year', $book?->publication_year)); ?>" required></div>
        <?php $__errorArgs = ['publication_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-4">
        <label for="price" class="form-label">Preço (R$)</label>
        <div class="input-group"><span class="input-group-text">R$</span><input type="text" id="price" name="price" inputmode="decimal" placeholder="49,90"
               class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('price', $book ? number_format((float) $book->price, 2, ',', '') : '')); ?>" required></div>
        <div class="form-text">Aceita vírgula ou ponto.</div>
        <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-4">
        <label for="copies" class="form-label">Exemplares</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-box-seam"></i></span><input type="number" id="copies" name="copies" min="0" max="100000" step="1"
               class="form-control <?php $__errorArgs = ['copies'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               value="<?php echo e(old('copies', $book?->copies ?? 1)); ?>" required></div>
        <?php $__errorArgs = ['copies'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12">
        <label for="cover" class="form-label">Capa (opcional)</label>
        <label for="cover" id="dropzone" class="dropzone d-flex align-items-center gap-3 w-100 mb-0 <?php $__errorArgs = ['cover'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-danger <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <i class="bi bi-cloud-arrow-up fs-1 text-secondary"></i>
            <div class="flex-grow-1">
                <div><strong>Escolher arquivo</strong> <span id="cover-name">ou arraste e solte aqui</span></div>
                <small class="text-muted">JPG, PNG ou WebP · até 2 MB <?php if($book?->coverUrl()): ?> · envie outra para substituir <?php endif; ?></small>
            </div>
            <div id="cover-preview">
                <?php if($book?->coverUrl()): ?>
                    <img src="<?php echo e($book->coverUrl()); ?>" alt="Capa atual" class="book-cover">
                <?php else: ?>
                    <div class="book-cover-ph"><i class="bi bi-book fs-3"></i></div>
                <?php endif; ?>
            </div>
            <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp" class="d-none">
        </label>
        <?php $__errorArgs = ['cover'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<script>
    // Sanitização no navegador (a validação de verdade continua no servidor)
    document.querySelectorAll('[data-sanitize]').forEach((el) =>
        el.addEventListener('input', () => { el.value = el.value.replace(/[<>]/g, ''); }));
    document.getElementById('price').addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^\d.,]/g, '');
    });
    document.getElementById('isbn').addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^\dXx-]/g, '');
    });

    // Capa: pré-visualização e arrastar/soltar
    const cover = document.getElementById('cover'), zone = document.getElementById('dropzone');
    const showCover = () => {
        const f = cover.files[0];
        if (!f) return;
        document.getElementById('cover-name').textContent = f.name;
        document.getElementById('cover-preview').innerHTML = '';
        const img = Object.assign(document.createElement('img'), { src: URL.createObjectURL(f), className: 'book-cover', alt: 'Pré-visualização' });
        document.getElementById('cover-preview').append(img);
    };
    cover.addEventListener('change', showCover);
    ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('drag')));
    zone.addEventListener('drop', (e) => { e.preventDefault(); if (e.dataTransfer.files.length) { cover.files = e.dataTransfer.files; showCover(); } });
</script>
<?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/books/_form.blade.php ENDPATH**/ ?>