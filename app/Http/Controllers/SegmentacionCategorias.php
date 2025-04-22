<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class SegmentacionCategorias extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $inicio = $request->input('inicio')
            ? Carbon::parse($request->input('inicio'))
            : Carbon::now()->startOfMonth();

        $fin = $request->input('fin')
            ? Carbon::parse($request->input('fin'))
            : Carbon::now()->endOfMonth();
    }
}
