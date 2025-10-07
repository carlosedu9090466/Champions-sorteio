<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pote extends Model
{
    protected $table = 'potes';

    protected $primaryKey = 'id';

    protected $dates = ['date'];

    protected $fillable = [
        'numero_pote'
    ];

    public function timePote(): HasMany {
        return $this->hasMany(Clube::class);
    }
}
