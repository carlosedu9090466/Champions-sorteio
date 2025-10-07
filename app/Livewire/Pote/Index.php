<?php

namespace App\Livewire\Pote;

use App\Models\Pote;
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
        Pote::findOrFail($id)->delete();
        session()->flash('success', 'Pote excluído com sucesso!');
    }


    public function render()
    {
        $potes = Pote::orderBy('numero_pote')
                    ->latest()
                    ->paginate(5);

        return view('livewire.pote.index', compact('potes'));
    }
}
