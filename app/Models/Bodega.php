<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bodega extends Model
{
    use HasFactory;

    protected $table = 'bodegas';

    protected $fillable = [
        'nombre',
        'ubicacion'
    ];

    /**
     * Relación: Una bodega tiene muchos productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_bodega');
    }
}