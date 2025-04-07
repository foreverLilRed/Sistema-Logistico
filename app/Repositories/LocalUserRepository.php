<?php

namespace App\Repositories;

use App\Http\Resources\SolicitanteResource;
use App\Models\Solicitante;
use App\Models\User;

class LocalUserRepository implements UserRepositoryInterface{

    public function buscar($query){
        $solicitantes = Solicitante::where('encargado', 'like', '%' . $query . '%')
            ->orWhere('area')->get()->map(function($user){
                return [
                    'id' => $user->id, 'area' => $user->area, 'encargado' => $user->encargado
                ];
            });

        return $solicitantes->isNotEmpty() ? $solicitantes : null;
    }

    public function guardar($data){
        User::create([
            'area' => $data['area'],
            'encargado' => $data['encargado']
        ]);
    }

    public function existe($id): bool{
        return Solicitante::where('id', $id)->exists();
    }

    public function obtener($id){
        $solicitante = Solicitante::find($id);
        return $solicitante ? new SolicitanteResource($solicitante) : null;
    }
}