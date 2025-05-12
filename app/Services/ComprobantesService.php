<?php 

namespace App\Services;

use App\Models\Compra;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ComprobantesService{
    /**
     * Busca compras por tipo de documento y número de comprobante con su relación movible.
     *
     * @param string $tipoDocumento
     * @param string $numeroComprobante
     * @return Collection
     *
     * @throws ModelNotFoundException
     */
    public function buscarMovimientos(string $tipoDocumento, string $numeroComprobante): Collection {
        $compras = Compra::with('movimiento.stock.item','movimiento.stock.unidad')
            ->where('tipo_documento', $tipoDocumento)
            ->where('numero_documento', $numeroComprobante)
            ->get();

        if ($compras->isEmpty()) {
            throw new ModelNotFoundException("No se encontraron movimientos para el comprobante {$tipoDocumento} - {$numeroComprobante}");
        }

        return $compras;
    }

    public function calcularTotal(Collection $compras): float {
        return round($compras->sum('monto'), 2);
    }
}