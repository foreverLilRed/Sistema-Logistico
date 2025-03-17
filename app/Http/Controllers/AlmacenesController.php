<?php

namespace App\Http\Controllers;

use App\Http\Resources\AlmacenResource;
use App\Models\Almacen;
use DB;
use Exception;
use Illuminate\Http\Request;

class AlmacenesController extends Controller
{
    public function search(Request $request){
        $search = $request->query('search');
    
        $almacenes = Almacen::filter($search)
            ->paginate(10) 
            ->withQueryString();
    
        return response()->json([
            'data' => AlmacenResource::collection($almacenes),
            'links' => $almacenes->toArray()['links'], 
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'direccion' => ['required', 'string', 'min:5'],
        ], [
            'nombre.required' => 'El nombre del almacen es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'direccion.required' => 'La direccion es obligatoria.',
            'direccion.string' => 'La descripción debe ser un texto válido.',
            'direccion.min' => 'La descripción debe tener al menos 5 caracteres.',
        ]);

        try {
            DB::beginTransaction();
            $almacen = Almacen::create($validated);
            DB::commit();
            return response()->json(['success' => 'Almacén '.$almacen->nombre.' creado'], 201); 
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
