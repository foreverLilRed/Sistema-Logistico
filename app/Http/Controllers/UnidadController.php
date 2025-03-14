<?php

namespace App\Http\Controllers;

use App\Http\Resources\UnidadResource;
use App\Models\Unidad;
use Illuminate\Http\Request;

class UnidadController extends Controller
{
    public function search(Request $request){
        $search = $request->query('search');
    
        $categorias = Unidad::filter($search)
            ->paginate(10) 
            ->withQueryString();
    
        return response()->json([
            'data' => UnidadResource::collection($categorias),
            'links' => $categorias->toArray()['links'], 
        ]);
    }
}
