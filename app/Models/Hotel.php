<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'direccion', 'telefono', 'año', 'categoria_id'];

    // Un hotel pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Un hotel tiene muchas habitaciones
    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class);
    }
}