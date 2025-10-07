<?php

namespace App\Livewire\Clubes;

use App\Models\Clube;
use App\Models\Pais;
use App\Models\Pote;
use Livewire\Component;
use Throwable;

class Create extends Component
{

    public $nome,$pais_id,$pote_id;

    public $sigla;
    
    public $potes,$pais;

    public function mount(){
        $this->potes = Pote::all();
        $this->pais = Pais::all();
    }


    public function save()
    {

        $this->validate(['nome' => 'required|min:4', 
        'pais_id' => 'required|exists:pais,id', 
        'pote_id'=>'required|exists:potes,id']);

        try {
            Clube::create(['nome' => $this->nome, 
            'pais_id' => $this->pais_id, 
            'pote_id' => $this->pote_id]);
            
            session()->flash('success', 'Clube cadastrado com sucesso!');
            $this->reset('nome');
         
        } catch (Throwable $caught) {
            session()->flash('error', 'Clube já cadastrado!');
        }

    }


    public function render()
    {
        return view('livewire.clubes.create');
    }
}
