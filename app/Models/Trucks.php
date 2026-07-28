<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trucks extends Model
{
    protected $fillable = ['placa', 'cilindraje', 'modelo'];

    public function truker()
    {
        return $this->hasOne(Trukers::class, 'truck_id');
    }
}
