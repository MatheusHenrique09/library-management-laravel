<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Nome</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" id="name" name="name" maxlength="255" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer?->name) }}" required></div>
        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="cpf" class="form-label">CPF (opcional)</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-card-text"></i></span>
            <input type="text" id="cpf" name="cpf" maxlength="14" inputmode="numeric" placeholder="000.000.000-00" class="form-control @error('cpf') is-invalid @enderror" value="{{ old('cpf', $customer?->cpf) }}"></div>
        @error('cpf') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
            <input type="email" id="email" name="email" maxlength="255" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer?->email) }}" required></div>
        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="phone" class="form-label">Telefone</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
            <input type="text" id="phone" name="phone" maxlength="20" placeholder="(11) 91234-5678" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer?->phone) }}" required></div>
        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>
