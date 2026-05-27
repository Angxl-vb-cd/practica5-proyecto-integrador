<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource; // 👈 Importación obligatoria

class ProductoController extends Controller
{
    // 1. Leer todos los productos (Read)
    public function index()
    {
        $productos = Producto::all();
        return ProductoResource::collection($productos); // Formato unificado
    }

    // 2. Crear un nuevo producto (Create) con FormData e imagen
    public function store(Request $request) {
        $request->validate([
            'nombre'      => 'required|string',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric',
            'stock'       => 'required|integer',
            'imagen'      => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ]);

        $producto = new Producto();
        $producto->nombre = $request->input('nombre');
        $producto->descripcion = $request->input('descripcion');
        $producto->precio = $request->input('precio');
        $producto->stock = $request->input('stock');

        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $rutaImagen; // Guarda la ruta exacta: "productos/nombre.png"
        }

        $producto->save();

        return new ProductoResource($producto);
    }

    // 3. Mostrar un producto específico por ID
    public function show($id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        return new ProductoResource($producto);
    }

    // 4. Actualizar un producto (Update)
    public function update(Request $request, $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $request->validate([
            'nombre'      => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|required|string',
            'precio'      => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
        ]);

        $producto->update($request->all());
        return new ProductoResource($producto);
    }

    // 5. Eliminar un producto (Delete)
    public function destroy($id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->delete();
        return response()->json(null, 204);
    }
}