<?php

namespace App\Http\Controllers;

use App\Services\InventarioService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventarioController extends Controller
{
    private InventarioService $inventarioService;

    public function __construct(InventarioService $inventarioService)
    {
        $this->inventarioService = $inventarioService;
    }

    public function index(){
        return Inertia::render('Inventarios/Index',[
            'data' => $this->inventarioService->reporteUnico()
        ]);
    }
}
