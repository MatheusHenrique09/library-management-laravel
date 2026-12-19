{{-- Campos compartilhados entre "cadastrar" e "editar". Espera $book (ou null). --}}
<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Título</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-book"></i></span><input type="text" id="title" name="title" maxlength="255" data-sanitize
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $book?->title) }}" required></div>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="genre" class="form-label">Gênero</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-grid-fill"></i></span><input type="text" id="genre" name="genre" list="genre-list" maxlength="100" data-sanitize
               class="form-control @error('genre') is-invalid @enderror"
               value="{{ old('genre', $book?->genre) }}" required></div>
        <datalist id="genre-list">@foreach(($genres ?? []) as $g)<option value="{{ $g }}">@endforeach</datalist>
        @error('genre') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label">Autor</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-person-fill"></i></span><input type="text" id="author" name="author" maxlength="255" data-sanitize
               class="form-control @error('author') is-invalid @enderror"
               value="{{ old('author', $book?->author) }}" required></div>
        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-upc"></i></span><input type="text" id="isbn" name="isbn" maxlength="17" inputmode="numeric" placeholder="978-85-359-0277-5"
               class="form-control @error('isbn') is-invalid @enderror"
               value="{{ old('isbn', $book?->isbn) }}" required></div>
        <div class="form-text">10 ou 13 dígitos. Hífens são aceitos.</div>
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="publication_year" class="form-label">Ano de publicação</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-calendar3"></i></span><input type="number" id="publication_year" name="publication_year" min="1000" max="{{ now()->year + 1 }}"
               class="form-control @error('publication_year') is-invalid @enderror"
               value="{{ old('publication_year', $book?->publication_year) }}" required></div>
        @error('publication_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="price" class="form-label">Preço (R$)</label>
        <div class="input-group"><span class="input-group-text">R$</span><input type="text" id="price" name="price" inputmode="decimal" placeholder="49,90"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $book ? number_format((float) $book->price, 2, ',', '') : '') }}" required></div>
        <div class="form-text">Aceita vírgula ou ponto.</div>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="copies" class="form-label">Exemplares</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-box-seam"></i></span><input type="number" id="copies" name="copies" min="0" max="100000" step="1"
               class="form-control @error('copies') is-invalid @enderror"
               value="{{ old('copies', $book?->copies ?? 1) }}" required></div>
        @error('copies') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="cover" class="form-label">Capa (opcional)</label>
        <label for="cover" id="dropzone" class="dropzone d-flex align-items-center gap-3 w-100 mb-0 @error('cover') border-danger @enderror">
            <i class="bi bi-cloud-arrow-up fs-1 text-secondary"></i>
            <div class="flex-grow-1">
                <div><strong>Escolher arquivo</strong> <span id="cover-name">ou arraste e solte aqui</span></div>
                <small class="text-muted">JPG, PNG ou WebP · até 2 MB @if($book?->coverUrl()) · envie outra para substituir @endif</small>
            </div>
            <div id="cover-preview">
                @if($book?->coverUrl())
                    <img src="{{ $book->coverUrl() }}" alt="Capa atual" class="book-cover">
                @else
                    <div class="book-cover-ph"><i class="bi bi-book fs-3"></i></div>
                @endif
            </div>
            <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp" class="d-none">
        </label>
        @error('cover') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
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
