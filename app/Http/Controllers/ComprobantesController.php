<?php

namespace App\Http\Controllers;

use App\Http\Resources\ComprobanteResource;
use App\Services\ComprobantesService;
use Illuminate\Support\Facades\Request as FacadeRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Str;

class ComprobantesController extends Controller
{
    private ComprobantesService $comprobantesService;

    public function __construct(ComprobantesService $comprobantesService)
    {
        $this->comprobantesService = $comprobantesService;
    }
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $tipoDocumento = $request->get('tipo_documento');
        $numeroComprobante = $request->get('numero_comprobante');

        $comprobantes = null;

        if(isset($tipoDocumento) && isset($numeroComprobante)){
            try{
                $comprobantes = $this->comprobantesService->buscarMovimientos($tipoDocumento, $numeroComprobante);
            } catch (\Exception $e) {
                $request->flash();
                $docName = ucfirst(strtolower($tipoDocumento)).' - '.$numeroComprobante;
                return redirect()->back()->withErrors(['error' => 'No se encontraron movimientos para el comprobante '.$docName]);
            }
        }
        return Inertia::render('Comprobantes/Index', [
            'comprobantes' => fn() => $comprobantes ? ComprobanteResource::collection($comprobantes) : null,
            'total' => fn() => $comprobantes ? $this->comprobantesService->calcularTotal($comprobantes) : 0
        ]);
    }
}
