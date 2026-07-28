<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = ['nombre', 'departamento'];

    public function pakages()
    {
        return $this->hasMany(Pakages::class, 'province_id');
    }
}
