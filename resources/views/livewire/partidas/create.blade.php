<div class="container mt-4">

    <h2>Clube - {{ $clube->nome }}</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">

            <input type="hidden" wire:model="casa_clube_id">
            <input type="hidden" wire:model="pais_id">
            <input type="hidden" wire:model="pote_id">

        </div>

        <button type="submit" class="btn btn-primary">Sortear confrontos</button>

        <a href="{{ route('clube.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</div>
