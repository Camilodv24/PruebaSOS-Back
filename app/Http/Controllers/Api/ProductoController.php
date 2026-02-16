<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('bodega');

        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('estado')) {
            $estados = $request->estado;

            if (is_array($estados)) {
                $query->whereIn('estado', $estados);
            } else {
                $query->where('estado', $estados);
            }
        }

        if ($request->filled('id_bodega')) {
            $query->where('id_bodega', $request->id_bodega);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'codigo' => 'required|string|unique:productos,codigo',
            'existencia' => 'required|integer|min:0',
            'id_bodega' => 'required|exists:bodegas,id',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo,pendiente'
        ]);

        $producto = Producto::create($validated);

        return response()->json([
            'message' => 'Producto creado correctamente',
            'data' => $producto
        ], 201);
    }

    public function show($id)
    {
        $query = Producto::with('bodega')->findOrFail($id);

        return response()->json([
            'message' => 'Producto creado correctamente',
            'data' => $query
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:150',
            'codigo' => 'sometimes|string|unique:productos,codigo,' . $id,
            'existencia' => 'sometimes|integer|min:0',
            'id_bodega' => 'sometimes|exists:bodegas,id',
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|in:activo,inactivo,pendiente'
        ]);

        $producto->update($validated);

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'data' => $producto
        ], 200);
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], 200);
    }
}
