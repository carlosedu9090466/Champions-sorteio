<div class="container mt-4">
    <h2>Editar País</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="update">
        <div class="mb-3">
            <label>Nome do país</label>
            <input type="text" wire:model="nome" class="form-control">
            @error('nome') <span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label>Sigla</label>
            <input type="text" wire:model="sigla" class="form-control">
            @error('sigla') <span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn btn-success">Atualizar</button>
        <a href="{{ route('pais.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>
