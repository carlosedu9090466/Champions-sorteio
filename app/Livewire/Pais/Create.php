<?php

namespace App\Livewire\Pais;

use App\Models\Pais;
use Livewire\Component;
use Throwable;

class Create extends Component
{
    public $nome;

    public $sigla;

    public function save()
    {

        $this->validate(['nome' => 'required|min:4', 'sigla' => 'required|min:2']);

        try {
            Pais::create(['nome' => $this->nome, 'sigla' => $this->sigla]);
            session()->flash('success', 'País cadastrado com sucesso!');
            $this->reset();
         
        } catch (Throwable $caught) {
            session()->flash('error', 'País já cadastrado!');
        }

    }

    public function render()
    {
        return view('livewire.pais.create');
    }
}
