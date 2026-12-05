<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lavage extends Model
{

    public function packs()
    {
        return $this->hasMany(Pack::class);
    }


public function images()
{
    return $this->hasMany(LavageImage::class);
}
public function user()
{
    return $this->belongsTo(User::class);
}
public function reservations()
{
    return $this->hasMany(\App\Models\Reservation::class);
}

protected $fillable = [
    'name',
    'photo',
    'telephone',
    'type',
    'localisation',
    'user_id'
];
}