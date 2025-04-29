<?php

namespace App\Repositories;

use App\Exceptions\GTHApiException;
use App\Services\GthService;

class ApiUserRepository implements UserRepositoryInterface{

    protected GthService $gthService;

    public function __construct(GthService $gthService)
    {
        $this->gthService = $gthService;
    }
    public function buscar($busqueda){
        $busqueda = $busqueda ?? '';
        return $this->gthService->buscarTrabajadores($busqueda);
    }

    public function guardar(array $data){
        return $data;
    }

    public function existe($id): bool{
        return true;
    }

    public function obtener($id){
        try{
            return $this->gthService->buscarTrabajador($id);
        } catch(GTHApiException $e){
            return null;
        }
    }
}