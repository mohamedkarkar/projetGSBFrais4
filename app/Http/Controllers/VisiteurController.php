<?php

namespace App\Http\Controllers;

use App\Models\Visiteur;
use App\Services\VisiteurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class VisiteurController extends Controller
{
    public function login()
    {
        return view('formLogin');
    }

    public function auth(Request $request)
    {
        $login = $request->input('login');
        $pwd = $request->input('mdp');

        $service = new VisiteurService();
        if($service->signIn($login, $pwd)){
            return redirect(url('/'));
        }else{
            $erreur = "Identifiant ou mot de passe incorrect";
            return view('/formLogin', compact('erreur'));
        }
    }

    public function logout()
    {
        Session::forget('id_visiteur');
        return redirect('/connecter');
    }
}
