<div class="container mt-4">

    <h2>Crie um novo País</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do País</label>
            <input type="text" id="nome" class="form-control" wire:model="nome">
            @error('nome')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sigla" class="form-label">Sigla do País</label>
            <input type="text" id="sigla" class="form-control" wire:model="sigla">
            @error('sigla')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar</button>

         <a href="{{ route('pais.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</div>
