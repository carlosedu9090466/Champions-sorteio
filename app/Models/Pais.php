<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pais extends Model
{
    protected $table = 'pais';

    protected $primaryKey = 'id';

    protected $dates = ['date'];

    protected $fillable = [
        'nome','sigla'
    ];

    public function Time(): HasMany {
        return $this->hasMany(Clube::class);
    }
}
