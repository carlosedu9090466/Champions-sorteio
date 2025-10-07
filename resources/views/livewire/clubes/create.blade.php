<div class="container mt-4">

    <h2>Crie um novo clube</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Clube</label>
            <input type="text" id="nome" class="form-control" wire:model="nome">
            @error('nome')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-select" wire:model="pais_id" aria-label="Selecione o País">
                <option value="">Selecione o País</option>
                @foreach ($pais as $pai)
                    <option value="{{ $pai->id }}">{{ $pai->nome }} - {{ $pai->sigla }}</option>
                @endforeach
            </select>
            @error('pais_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>


        <div class="mb-3">
            <select class="form-select" wire:model="pote_id" aria-label="Selecione o pote">
                <option value="">Selecione o pote</option>
                @foreach ($potes as $pote)
                    <option value="{{ $pote->id }}">{{ $pote->numero_pote }}</option>
                @endforeach
            </select>
            @error('numero_pote')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar</button>

        <a href="{{ route('clube.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</div>
