<?php

namespace App\Livewire\Pais;

use App\Models\Pais;
use Livewire\Component;

class Edit extends Component
{
    public $pais;

    public $nome;

    public $sigla;

    public function mount(Pais $pais)
    {
        $this->pais = $pais;
        $this->nome = $pais->nome;
        $this->sigla = $pais->sigla;
    }

    public function update()
    {
        $this->validate(['nome' => 'required|min:3','sigla' => 'required|min:2',]);
        $this->pais->update(['nome' => $this->nome,'sigla' => $this->sigla,]);

        session()->flash('success', 'Pais atualizado com sucesso!');
        
    }

    public function render()
    {
        return view('livewire.pais.edit');
    }
}
