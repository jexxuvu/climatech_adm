<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subtipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'imagen',
        'estado'
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function presentaciones(): HasMany
    {
        return $this->hasMany(Presentacion::class);
    }
}
