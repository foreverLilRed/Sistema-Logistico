<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClasificacionResource;
use App\Models\Clasificacion;
use Illuminate\Http\Request;

class ClasificacionController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->query('search');
    
        $clasificaciones = Clasificacion::filter($search)
            ->paginate(5) 
            ->withQueryString();
    
        return response()->json([
            'data' => ClasificacionResource::collection($clasificaciones),
            'links' => $clasificaciones->toArray()['links'], 
        ]);
    }
}
