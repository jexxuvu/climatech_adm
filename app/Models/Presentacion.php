<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presentacion extends Model
{
    use HasFactory;
    protected $table = 'presentaciones';

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}
