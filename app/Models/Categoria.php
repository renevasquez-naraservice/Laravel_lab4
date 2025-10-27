<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    //Agregamos el código luego de los Seeders
    //modelo de Categoría
    protected $table = 'categoria';
    protected $fillable = ['nombre','descripcion'];

    // Creamos el método que recupera los datos de la tabla
    public function productos()
    {
        return $this->hasMany(Producto::class,'categoria_id');
    }
}
