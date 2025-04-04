<?php

namespace App\Repositories;

class ApiUserRepository implements UserRepositoryInterface{
    public function buscar($query){
        return $query;
    }

    public function guardar(array $data){
        return $data;
    }
}