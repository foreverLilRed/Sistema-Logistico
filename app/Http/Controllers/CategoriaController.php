<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use DB;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    public function index()
    {
        return Inertia::render('Categorias/Index');
    }
    /**
     * Display a listing of the resource.
     */
    public function search(Request $request)
    {
        $search = $request->query('search');
    
        $categorias = Categoria::filter($search)
            ->paginate(2) 
            ->withQueryString();
    
        return response()->json([
            'data' => CategoriaResource::collection($categorias),
            'links' => $categorias->toArray()['links'], 
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Categorias/Create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:255',
            'descripcion' => 'nullable|string|min:5|max:1000',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',

            'descripcion.string' => 'La descripción debe ser un texto.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'descripcion.max' => 'La descripción no puede tener más de 1000 caracteres.',
        ]);

        try {
            DB::beginTransaction();

            $categoria = Categoria::create($validated);

            DB::commit();

            return redirect()->back()->with('success', 'La categoria ' . $categoria->nombre . ' se ha guardado correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Hubo un problema al guardar la categoria: ' . $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        //
    }
}
