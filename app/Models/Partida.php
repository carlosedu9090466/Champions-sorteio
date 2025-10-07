<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partida extends Model
{
    protected $table = 'partidas';

    protected $primaryKey = 'id';

    protected $dates = ['date'];

    protected $fillable = [
        'casa_clube_id','fora_clube_id','rodada','id_pote_partida'
    ];
}
