<div class="container mt-4">

    <h2>Crie um novo Pote</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <select class="form-select" wire:model="numero_pote" aria-label="Default select example">
                <option selected>Selecione o número pote</option>
                <option value="1">pote 1</option>
                <option value="2">Pote 2</option>
                <option value="3">Pote 3</option>
                <option value="4">Pote 4</option>
            </select>
            @error('numero_pote')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar</button>

        <a href="{{ route('pote.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</div>
