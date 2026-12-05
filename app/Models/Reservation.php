<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    //
    public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

public function lavage()
{
    return $this->belongsTo(\App\Models\Lavage::class);
}

public function pack()
{
    return $this->belongsTo(\App\Models\Pack::class);
}
    protected $fillable = [
        'user_id',
        'lavage_id',
        'pack_id',
        'date',
        'time',
        'status',
    ];
}
