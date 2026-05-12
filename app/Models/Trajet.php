<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    protected $fillable = [
    'user_id',
    'depart',
    'destination',
    'trajet_data'
];
public function user()
{
    return $this->belongsTo(User::class);
}
    //
}
