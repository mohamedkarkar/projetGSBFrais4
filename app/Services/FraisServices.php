<?php

namespace App\Services;
use App\Models\Frais;

class FraisServices
{
    public function getListFrais($id_visiteur){
        $liste = Frais::query()->where('id_visiteur', '=', $id_visiteur)->get();
        return $liste;
    }

    public function saveFrais(Frais $frais){
        $frais->save();
    }
}
