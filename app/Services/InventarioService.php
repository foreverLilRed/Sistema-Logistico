<?php

namespace App\Services;

use App\Http\Resources\CategoriaResource;
use App\Http\Resources\InventarioResource;
use App\Models\Almacen;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Stock;

class InventarioService 
{
    private StockService $stockService;
    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function getStockTotal($almacenId, $inicio, $fin){
        return $this->getEntradasEnFechas($almacenId, $inicio, $fin) - $this->getSalidasEnFechas($almacenId, $inicio, $fin);
    }

    public function getEntradasEnFechas($almacenId, $inicio, $fin){
        $almacen = Almacen::find($almacenId);

        return $almacen->stocks->sum(function($stock) use ($inicio, $fin){
            return $this->stockService->getEntradasEnFechas($stock->id, $inicio, $fin);
        });
    }

    public function getSalidasEnFechas($almacenId, $inicio, $fin){
        $almacen = Almacen::find($almacenId);

        return $almacen->stocks->sum(function($stock) use ($inicio, $fin){
            return $this->stockService->getSalidasEnFechas($stock->id, $inicio, $fin);
        });
    }

    public function stockTotal($almacenId){
        $almacen = Almacen::find($almacenId);

        return $almacen->stocks->sum(function ($stock) {
            return $this->stockService->stockTotal($stock->id);
        });
    }

    public function stockDisponible($almacenId){
        $almacen = Almacen::find($almacenId);

        return $almacen->stocks->sum(function ($stock) {
            return $this->stockService->stockDisponible($stock->id);
        });
    }

    public function valor($almacenId){
        $almacen = Almacen::find($almacenId);

        return $almacen->stocks->sum(function($stock){
            return $stock->costoTotal();
        });
    }


    public function categoriaPredominante($almacenId)
    {
        $almacen = Almacen::find($almacenId);
        if (!$almacen) {
            return null;
        }
    
        $categoriaId = Stock::where('almacen_id', $almacenId)
            ->with('item.categoria')
            ->get()
            ->groupBy('item.categoria_id')
            ->map(fn ($stocks) => $stocks->sum(fn ($stock) => $this->stockService->stockDisponible($stock->id)))
            ->sortDesc()
            ->keys()
            ->first(); 
    
        return $categoriaId ? new CategoriaResource(Categoria::find($categoriaId)) : null;
    }

    public function categoriaPredomintanteGeneral(){
    
        $categoriaId = Stock::query()
            ->with('item.categoria')
            ->get()
            ->groupBy('item.categoria_id')
            ->map(fn ($stocks) => $stocks->sum(fn ($stock) => $this->stockService->stockDisponible($stock->id)))
            ->sortDesc()
            ->keys()
            ->first(); 
    
        return $categoriaId ? new CategoriaResource(Categoria::find($categoriaId)) : null;
    }
    
}
