<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         Producto::create([
            'nombre'=>'Laptop Lenovo',
            'precio'=>'4850.50',
            'categoria_id'=>'1',
        ]);
         Producto::create([
            'nombre'=>'Sarten',
            'precio'=>'48.50',
            'categoria_id'=>'2',
        ]);
         Producto::create([
            'nombre'=>'Camiseta Real Madrid',
            'precio'=>'850.50',
            'categoria_id'=>'3',
        ]);
         Producto::create([
            'nombre'=>'El Principito',
            'precio'=>'50.50',
            'categoria_id'=>'4',
        ]);
    }
}
