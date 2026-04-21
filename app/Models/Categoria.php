<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = ['iva', 'descripcion'];

    // Relación: Una categoría tiene muchos hoteles
    public function hoteles()
    {
        return $this->hasMany(Hotel::class);
    }
}