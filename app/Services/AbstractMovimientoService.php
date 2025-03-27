<?php

namespace App\Services;

use App\Exceptions\StockInsuficienteException;
use App\Models\Movimiento;
use App\Rules\StockDisponible;
use DB;
use Exception;

class AbstractMovimientoService{
    protected array $pasosPipeline = [];

    public function __construct(){
        array_unshift($this->pasosPipeline, new StockDisponible());
    }

    public function crearMovimiento(array $data){
        try {
            DB::beginTransaction();
    
            app(abstract: 'pipeline')
                ->send(passable: $data)
                ->through(pipes: $this->pasosPipeline)
                ->thenReturn();
    
            $movibleType = "App\\Models\\" . $data['movible']['movible_type'];
    
            if (!class_exists($movibleType)) {
                throw new Exception("No existe el tipo de movimiento.");
            }
    
            $movible = $movibleType::create($data['movible']);
    
            if (!$movible) {
                throw new Exception("No se pudo crear el movimiento.");
            }
    
            Movimiento::create([
                'stock_id' => $data['stock_id'],
                'descripcion' => $data['descripcion'],
                'monto' => $data['monto'],
                'fecha' => $data['fecha'],
                'observaciones' => $data['observaciones'],
                'movible_id' => $movible->id,
                'movible_type' => $movibleType,
            ]);
    
            DB::commit();
            return $movible;
    
        } catch (StockInsuficienteException $e) {
            DB::rollBack();
            throw new StockInsuficienteException($e->getMessage());
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
    
}