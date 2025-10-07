<?php

namespace App\Livewire\Clubes;

use App\Models\Clube;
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
        Clube::findOrFail($id)->delete();
        session()->flash('success', 'País excluído com sucesso!');
    }

    public function render()
    {
    
        $clubes = Clube::with(['liga', 'pote'])
            ->select('clubes.id','clubes.nome as clube_nome', 'pais.nome as liga', 'potes.numero_pote')
            ->join('pais', 'pais.id', '=', 'clubes.pais_id')
            ->join('potes', 'potes.id', '=', 'clubes.pote_id')
            ->orderBy('potes.numero_pote', 'asc')
            ->orderBy('pais.nome', 'asc')
            ->orderBy('clubes.nome', 'asc')
            ->paginate(9);

        return view('livewire.clubes.index', compact('clubes'));
    }
}
