<div class="container mt-4">

 @include('livewire.menu.index')

   <h2>Lista de Clubes</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <input type="text" wire:model="search" placeholder="Pesquisar..." class="form-control mb-3">

    <a href="{{ route('clube.create') }}" class="btn btn-primary mb-3">Novo Clube</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>id_Clube</th>
                <th>Liga</th>
                <th>Clube</th>
                <th>pote</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clubes as $clube)   
            <tr>
                    <td>{{ $clube->id }}</td>
                    <td>{{ $clube->liga }}</td>
                    <td>{{ $clube->clube_nome }}</td>
                    <td>{{ $clube->numero_pote }}</td>
                    <td>
                        <a href="{{ route('partida.create', $clube) }}" class="btn btn-primary btn-sm">Sortear Confrontos</a>
                        <a href="{{ route('clube.edit', $clube) }}" class="btn btn-warning btn-sm">Editar</a>
                        <button wire:click="delete({{ $clube->id }})" class="btn btn-danger btn-sm">Excluir</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum Clube encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $clubes->links() }}
</div>
