<?php

namespace App\Http\Controllers;

use App\Exceptions\ReporteVacioException;
use App\Services\ReporteServices;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Rap2hpoutre\FastExcel\FastExcel;
class ReporteController extends Controller
{
    private ReporteServices $reporteServices;
    public function __construct(ReporteServices $reporteServices)
    {
        $this->reporteServices = $reporteServices;
    }

    public function index()
    {
        return Inertia::render('Reportes/Index');
    }

    public function reporteSalidas(Request $request)
    {
        $request->validate([
            'inicio' => 'required|date',
            'fin' => 'required|date',
        ]);

        try {
            return $this->reporteServices->reporteSalidas($request['inicio'], $request['fin']);

        } catch (Exception $e) {
            return response()->json(['error' => 'Error al generar el reporte: ' . $e->getMessage()], 500);
        } catch (ReporteVacioException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function reporteEntradas(Request $request)
    {
        $request->validate([
            'inicio' => 'required|date',
            'fin' => 'required|date',
        ]);

        try {
            return $this->reporteServices->reporteEntradas($request['inicio'], $request['fin']);

        } catch (Exception $e) {
            return response()->json(['error' => 'Error al generar el reporte: ' . $e->getMessage()], 500);
        } catch (ReporteVacioException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function reporteConsolidadoQR()
    {

        try {
            return $this->reporteServices->descargarConsolidadoQR();

        } catch (Exception $e) {
            return response()->json(['error' => 'Error al generar el reporte: ' . $e->getMessage()], 500);
        } catch (ReporteVacioException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
