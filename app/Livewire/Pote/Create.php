<?php

namespace App\Livewire\Pote;

use App\Models\Pote;
use Livewire\Component;
use Throwable;

class Create extends Component
{
    public $numero_pote;

    public function save()
    {

        $this->validate(['numero_pote' => 'required']);

        try {
            Pote::create(['numero_pote' => $this->numero_pote]);
            session()->flash('success', 'Pote cadastrado com sucesso!');
            $this->reset();

        } catch (Throwable $caught) {
            session()->flash('error', 'Pote já cadastrado!');
        }

    }

    public function render()
    {
        return view('livewire.pote.create');
    }
}
