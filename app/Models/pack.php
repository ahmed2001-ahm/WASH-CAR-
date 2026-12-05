<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pack extends Model
{
    public function lavage()
    {
        return $this->belongsTo(Lavage::class);
    }
    protected $fillable = [
        'lavage_id',
        'name',
        'price',
        'description'
    ];
}