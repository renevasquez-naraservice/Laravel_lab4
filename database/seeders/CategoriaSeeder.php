<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create([
            'nombre' => 'Electrónica',
            'descripcion' => 'Dispositivos y accesorios tecnológicos',
        ]);

        Categoria::create([
            'nombre' => 'Hogar',
            'descripcion' => 'Artículos para el hogar y la cocina',
        ]);

        Categoria::create([
            'nombre' => 'Deportes',
            'descripcion' => 'Equipamiento y ropa deportiva',
        ]);

        Categoria::create([
            'nombre' => 'Libros',
            'descripcion' => 'Libros de diferentes géneros y autores',
        ]);
    }
}
