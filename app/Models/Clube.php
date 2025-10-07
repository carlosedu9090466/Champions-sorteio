<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Clube extends Model
{
     protected $table = 'clubes';

    protected $primaryKey = 'id';

    protected $dates = ['date'];

    protected $fillable = [
        'nome','pais_id','pote_id',
    ];

    public function liga(): BelongsTo {
        return $this->belongsTo(Pais::class, 'pais_id');
    }

    public function pote(): BelongsTo {
        return $this->belongsTo(Pote::class, 'pote_id');
    }
}
