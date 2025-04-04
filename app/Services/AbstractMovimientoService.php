<?php

namespace App\Services;

use App\Exceptions\DevolucionIncompletaExcepction;
use App\Exceptions\StockInsuficienteException;
use App\Models\Movimiento;
use App\Rules\StockDisponible;
use DB;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
                'solicitante_id' => $data['solicitante_id'],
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
        } catch (DevolucionIncompletaExcepction $e) {
            DB::rollBack();
            throw new DevolucionIncompletaExcepction($e->getMessage());
        } catch (ModelNotFoundException $e){
            DB::rollBack();
            throw new ModelNotFoundException($e->getMessage());
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
    
}