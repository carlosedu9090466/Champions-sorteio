<div class="container mt-4">

 @include('livewire.menu.index')

   <h2>Lista de Potes</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <input type="text" wire:model="search" placeholder="Pesquisar..." class="form-control mb-3">

    <a href="{{ route('pote.create') }}" class="btn btn-primary mb-3">Novo Pote</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>id</th>
                <th>Pote</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($potes as $pote)
                <tr>
                    <td>{{ $pote->id }}</td>
                    <td>{{ $pote->numero_pote }}</td>
                    <td>
                        {{-- <a href="{{ route('pais.show', $post) }}" class="btn btn-info btn-sm">Ver</a> --}}
                        <a href="{{ route('pote.edit', $pote) }}" class="btn btn-warning btn-sm">Editar</a>
                        <button wire:click="delete({{ $pote->id }})" class="btn btn-danger btn-sm">Excluir</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum pote encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $potes->links() }}
</div>
