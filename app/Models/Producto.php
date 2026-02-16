<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Producto extends Model
{
    use HasFactory;
    protected $table = "productos";
    protected $fillable = [
        'nombre',
        'codigo',
        'existencia',
        'id_bodega',
        'descripcion',
        'estado'
    ];
    /**
     * Relación: Un producto pertenece a una bodega
     */
    public function bodega()
    {
        return $this->belongsTo(Bodega::class, 'id_bodega');
    }
}
