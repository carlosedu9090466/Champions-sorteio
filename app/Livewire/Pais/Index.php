<?php

namespace App\Livewire\Pais;

use App\Models\Pais;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    
    public function delete($id)
    {
        Pais::findOrFail($id)->delete();
        session()->flash('success', 'País excluído com sucesso!');
    }

    public function render()
    {
        $paises = Pais::orderBy('nome')
                    ->latest()
                    ->paginate(5);

        return view('livewire.pais.index', compact('paises'));
    }
}
