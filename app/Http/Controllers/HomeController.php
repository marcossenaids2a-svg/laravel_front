<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function mostrarHome(Request $request)
    {
        $usuario = $request->attributes->get('usuario');

        return view('home', [
            'usuario' => $usuario,
            'usuario_nome' => $usuario->email,
        ]);
    }
}
