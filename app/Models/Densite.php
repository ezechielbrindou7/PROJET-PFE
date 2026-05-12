<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Densite extends Model
{
    protected $fillable = [
    'zone_id',
    'heure',
    'densite'
];

public function zone()
{
    return $this->belongsTo(Zone::class);
}

    //
}
