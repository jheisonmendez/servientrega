<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pakages extends Model
{
    protected $fillable = ['descripcion', 'direccion', 'client_id', 'truker_id', 'province_id'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function truker()
    {
        return $this->belongsTo(Trukers::class, 'truker_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }
}
