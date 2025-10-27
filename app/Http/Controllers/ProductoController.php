<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productos = Producto::with('categoria')->get();
        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         // Crear o Registrar nuevo producto
        $producto = Producto::create($request->all());
        return response()->json($producto,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // Encontrar o buscar el producto
        $producto = Producto::findOrFail($id);
        return response()->json($producto,201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
         // Actualizar nuevo producto
        $producto = Producto::findOrFail($id);
        $producto = Producto::update($request->all());
        return response()->json($producto,200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
