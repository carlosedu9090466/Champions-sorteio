<?php

namespace App\Livewire\Partidas;

use App\Models\Clube;
use App\Models\Partida;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    public $clube;

    public $casa_clube_id;

    public $fora_clube_id;

    public $rodada;

    public $pais_id;

    public $pote_id;

    public function mount(Clube $clube)
    {
        $this->clube = $clube;

        $this->casa_clube_id = $clube->id;
        $this->pais_id = $clube->pais_id;
        $this->pote_id = $clube->pote_id;

    }

    private function clubesValidosPorPote(Clube $clube)
    {

        $clubes = Clube::where('id', '!=', $clube->id)
            ->where('pais_id', '!=', $clube->pais_id)
            ->get();

        $enfrentados = Partida::where(function ($q) use ($clube) {
            $q->where('casa_clube_id', $clube->id)
                ->orWhere('fora_clube_id', $clube->id);
        })
            ->get()
            ->flatMap(fn ($p) => [$p->casa_clube_id, $p->fora_clube_id])
            ->unique()
            ->toArray();

        $clubes = $clubes->reject(fn ($c) => in_array($c->id, $enfrentados));
        $confrontosPorPote = $this->confrontosPorPote($clube);

        $clubesValidos = $clubes->filter(function ($adv) use ($confrontosPorPote, $clube) {
            
            $poteId = $adv->pote_id;
            $confrontosDoClube = $confrontosPorPote[$poteId] ?? 0;
            $confrontosDoAdversario = $this->confrontosPorPote($adv)[$clube->pote_id] ?? 0;

   
            return $confrontosDoClube < 2 && $confrontosDoAdversario < 2;
        });


        return $clubesValidos->groupBy('pote_id');
    }

    private function jaExisteConfronto($clubeA, $clubeB)
    {
        return Partida::where(function ($q) use ($clubeA, $clubeB) {
            $q->where('casa_clube_id', $clubeA)->where('fora_clube_id', $clubeB);
        })->orWhere(function ($q) use ($clubeA, $clubeB) {
            $q->where('casa_clube_id', $clubeB)->where('fora_clube_id', $clubeA);
        })->exists();
    }

    private function verificarTimeConfrontosDefinidos($clubeId)
    {

        return Partida::where('casa_clube_id', $clubeId)
            ->count();

    }

    private function confrontosPorPote($clube)
    {
        return DB::table('partidas as p')
            ->join('clubes as c', function ($join) use ($clube) {
                $join->on('c.id', '=', DB::raw("CASE 
                    WHEN p.casa_clube_id = {$clube->id} THEN p.fora_clube_id
                    ELSE p.casa_clube_id END"));
            })
            ->where(function ($q) use ($clube) {
                $q->where('p.casa_clube_id', $clube->id)
                    ->orWhere('p.fora_clube_id', $clube->id);
            })
            ->select('c.pote_id', DB::raw('COUNT(*) as total'))
            ->groupBy('c.pote_id')
            ->pluck('total', 'pote_id');
    }

    private function getTimesPorPote($poteId,$clubeId)
    {
        return DB::query()
            ->fromSub(
                DB::table('partidas as p')
                    ->select('p.casa_clube_id as clube_id', 'c1.nome', 'p.id_pote_partida')
                    ->join('clubes as c1', 'p.casa_clube_id', '=', 'c1.id')
                    ->where('p.id_pote_partida', $poteId)
                    ->where('p.casa_clube_id',$clubeId)
                    ->unionAll(
                        DB::table('partidas as p')
                            ->select('p.fora_clube_id as clube_id', 'c2.nome', 'p.id_pote_partida')
                            ->join('clubes as c2', 'p.fora_clube_id', '=', 'c2.id')
                            ->where('p.id_pote_partida', $poteId)
                             ->where('p.fora_clube_id',$clubeId)
                    ),
                'todos_confrontos'
            )
            ->select('clube_id', 'nome', 'id_pote_partida', DB::raw('COUNT(*) as total_confrontos'))
            ->groupBy('clube_id', 'nome','id_pote_partida')
            ->orderByDesc('total_confrontos')
            ->first();
    }

    public function save()
    {

        if ($this->verificarTimeConfrontosDefinidos($this->casa_clube_id) == 4) {
            session()->flash('error', 'Há confrontos para este time salvo na base de dados!');

            return redirect()->route('clube.index');
        }

        DB::beginTransaction();

        try {
            $rodada = 0;

            $clubesValidos = $this->clubesValidosPorPote($this->clube);          
            foreach ($clubesValidos as $poteId => $clubes) {
                if ($clubes->isEmpty()) {
                    continue;
                }

                $quantidade = min(2, $clubes->count());
                $adversarios = $clubes->random($quantidade);

                foreach ($adversarios as $i => $adv) {
                   
                    $clubeGetconfrontoPote = $this->getTimesPorPote($poteId,$adv->id);
                    
                    if ($this->jaExisteConfronto($this->casa_clube_id, $adv->id)) {
                        continue;
                    }

                    $clubecasa = $this->getTimesPorPote($poteId, $this->casa_clube_id);
                  
                    if(isset( $clubecasa) && $clubecasa->total_confrontos > 1){
                        continue;
                    }  

                    if(isset($clubeGetconfrontoPote) && $clubeGetconfrontoPote->total_confrontos > 1){
                        continue;
                    }

                    $jogosCasa = Partida::where('casa_clube_id', $this->casa_clube_id)->count();
                    $jogosFora = Partida::where('fora_clube_id', $this->casa_clube_id)->count();

                    if ($jogosCasa < 4 && $jogosFora < 4) {
                        $casa = ($jogosCasa <= $jogosFora) ? $this->casa_clube_id : $adv->id;
                    } elseif ($jogosCasa >= 4) {
                        $casa = $adv->id;
                    } else {
                        $casa = $this->casa_clube_id;
                    }

                    $fora = ($casa === $this->casa_clube_id) ? $adv->id : $this->casa_clube_id;

                    Partida::create([
                        'casa_clube_id' => $casa, 'fora_clube_id' => $fora,
                        'id_pote_partida' => $poteId, 'rodada' => $rodada = $rodada + 1,
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Sorteio realizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error ao gerar os confrontos!');
            throw $e;
        }

        // $adversarios = [];

        // foreach ([1, 2, 3, 4] as $pot) {
        //     $times = Clube::with(['liga', 'pote'])
        //         ->select('clubes.id', 'clubes.nome', 'clubes.pais_id', 'clubes.pote_id', 'potes.numero_pote')
        //         ->join('pais', 'pais.id', '=', 'clubes.pais_id')
        //         ->join('potes', 'potes.id', '=', 'clubes.pote_id')
        //         ->where('clubes.pais_id', '<>', $this->pais_id)
        //         ->where('clubes.id', '<>', $this->casa_clube_id)
        //         ->where('potes.numero_pote', '=', $pot)
        //         ->inRandomOrder()
        //         ->take(2)
        //         ->get();
        //     $adversarios = array_merge($adversarios, $times->all());
        // }

        // foreach ($adversarios as $i => $adv) {
        //     if ($i % 2 == 0) {
        //         Partida::create([
        //             'casa_clube_id' => $this->casa_clube_id,
        //             'fora_clube_id' => $adv->id,
        //             'rodada' => $i + 1,
        //         ]);
        //     } else {
        //         Partida::create([
        //             'casa_clube_id' => $adv->id,
        //             'fora_clube_id' => $this->casa_clube_id,
        //             'rodada' => $i + 1,
        //         ]);
        //     }
        // }
        // mensagem
        session()->flash('success', 'Sorteio realizado com sucesso!');

    }

    public function render()
    {
        return view('livewire.partidas.create');
    }
}
