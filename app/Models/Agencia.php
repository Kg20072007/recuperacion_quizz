<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agencia extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'telefono', 'direccion', 'nombre_persona'];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'agencia_habitacion')
                    ->withPivot('fecha_ini', 'fecha_fin')
                    ->withTimestamps();
    }
}