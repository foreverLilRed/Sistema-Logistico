<?php

namespace App\Services;

use App\Exceptions\ReporteVacioException;
use Carbon\Carbon;
use DB;
use Exception;
use Log;
use Rap2hpoutre\FastExcel\FastExcel;

class ReporteServices
{
    private MovimientoService $movimientoService;
    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }
    public function reporteSalidas($inicio, $fin)
    {
        try {
            $inicio = Carbon::parse($inicio)->startOfDay();
            $fin = Carbon::parse($fin)->endOfDay();

            $reportes = DB::transaction(function () use ($inicio, $fin) {
                return $this->movimientoService
                    ->getConsumosQuery()
                    ->whereBetween('fecha', [$inicio, $fin])
                    ->with('solicitante')
                    ->orderBy('fecha', 'desc')
                    ->get();
            });

            Log::info("message",[
                'response' => $reportes
            ]);

            if ($reportes->isEmpty()) {
                throw new ReporteVacioException();
            }

            return (new FastExcel($reportes))->download(
                path: 'reporte_salidas_' . $inicio->format('Ymd') . '_' . $fin->format('Ymd') . '.xlsx',
                callback: function ($movimiento) {
                    return [
                        'Fecha' => $movimiento->fecha
                            ? Carbon::parse($movimiento->fecha)->format('Y-m-d')
                            : 'N/A',
                        'Area Solicitante' => $movimiento->solicitante
                            ? $movimiento->solicitante->area
                            : 'N/A',
                        'Encargado' => $movimiento->solicitante
                            ? $movimiento->solicitante->encargado
                            : 'N/A',
                        'Monto' => $movimiento->monto,
                        'Cod. Stock' => $movimiento->stock->id,
                        'Producto' => $movimiento->stock->item->nombre,
                    ];
                }
            );
        } catch (Exception $e) {
            Log::error('Error en reporte de salidas', [
                'mensaje' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;

        }
    }


}