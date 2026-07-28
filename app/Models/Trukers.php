<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trukers extends Model
{
    protected $fillable = ['nombre', 'celular', 'poblacion', 'salario', 'truck_id'];

    public function truck()
    {
        return $this->belongsTo(Trucks::class);
    }

    public function pakages()
    {
        return $this->hasMany(Pakages::class, 'truker_id');
    }
}
