<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // //modelo de Producto
    protected $table = 'producto';
    protected $fillable = ['nombre','precio','categoria_id'];

    // Creamos el 
    public function categoria()
    {
        return $this->belongsto(Categoria::class,'categoria_id');
    }
}
