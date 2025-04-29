<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Movimiento;
use App\Repositories\UserRepositoryInterface;
class SegmentacionService
{
    private StockService $stockService;
    private InventarioService $inventarioService;
    private MovimientoService $movimientoService;
    private UserRepositoryInterface $userRepository;

    public function __construct(
        StockService $stockService,
        InventarioService $inventarioService,
        MovimientoService $movimientoService,
        UserRepositoryInterface $userRepository
    ) {
        $this->stockService = $stockService;
        $this->inventarioService = $inventarioService;
        $this->movimientoService = $movimientoService;
        $this->userRepository = $userRepository;
    }

    public function items_ingresados($inicio, $fin, $maximo = 3)
    {
        $segmentacion = Item::with('stocks')->get()->map(function ($item) use ($inicio, $fin) {
            if ($item->stocks->isEmpty()) {
                return [
                    'item' => $item->nombre,
                    'ingresos' => 0,
                ];
            }

            $ingresos = $item->stocks->sum(function ($stock) use ($inicio, $fin) {
                return $this->stockService->getEntradasEnFechas($stock->id, $inicio, $fin);
            });

            return [
                'item' => $item->nombre,
                'ingresos' => $ingresos,
            ];
        });

        $segmentacion = $segmentacion->sortByDesc('ingresos')->values();

        $total = $segmentacion->sum('ingresos');

        $resultados = collect();
        $otros = [
            'item' => 'Otros',
            'ingresos' => 0,
            'porcentaje' => 0,
        ];

        foreach ($segmentacion as $i => $item) {
            $porcentaje = $total > 0 ? round(($item['ingresos'] / $total) * 100, 2) : 0;

            if ($i < $maximo) {
                $resultados->push([
                    'item' => $item['item'],
                    'ingresos' => $item['ingresos'],
                    'porcentaje' => $porcentaje,
                ]);
            } else {
                $otros['ingresos'] += $item['ingresos'];
            }
        }

        if ($segmentacion->count() > $maximo) {
            $otros['porcentaje'] = $total > 0 ? round(($otros['ingresos'] / $total) * 100, 2) : 0;
            $resultados->push($otros);
        }

        $resultados->push([
            'item' => 'TOTAL',
            'ingresos' => $total,
            'porcentaje' => 100,
        ]);

        return $resultados;
    }

    public function consumos_area($inicio, $fin){
        $consumos = $this->movimientoService->getConsumosQuery()->whereBetween('fecha', [$inicio, $fin])->get()->map(function ($movimiento) use ($inicio, $fin) {
            $solicitante = $this->userRepository->obtener($movimiento->solicitante->id);
            
            return [
                'area' => $solicitante ? $solicitante['area'] : 'Desconocido',
                'consumo' => $movimiento->monto,
            ];
        });

        return $consumos->groupBy('area')->map(function ($items, $area) {
            return [
                'area' => $area,
                'consumo' => $items->sum('consumo'),
            ];
        })->values();
    }

}