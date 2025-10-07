<div class="container mt-4">

     @include('livewire.menu.index')

    <h2>Lista de País</h2>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <input type="text" wire:model="search" placeholder="Pesquisar..." class="form-control mb-3">

    <a href="{{ route('pais.create') }}" class="btn btn-primary mb-3">Novo País</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>País</th>
                <th>Sigla</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paises as $pais)
                <tr>
                    <td>{{ $pais->nome }}</td>
                    <td>{{ $pais->sigla }}</td>
                    <td>
                        {{-- <a href="{{ route('pais.show', $post) }}" class="btn btn-info btn-sm">Ver</a> --}}
                        <a href="{{ route('pais.edit', $pais) }}" class="btn btn-warning btn-sm">Editar</a>
                        <button wire:click="delete({{ $pais->id }})" class="btn btn-danger btn-sm">Excluir</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum país encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $paises->links() }}

</div>
