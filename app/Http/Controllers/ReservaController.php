<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReservaResource;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function search(Request $request){
        $search = $request->query('search');

        $items = Reserva::filter($search)
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return response()->json([
            'data' => ReservaResource::collection($items),
            'links' => $items->toArray()['links'],
        ]);
    }
}
