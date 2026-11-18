<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function mostrarPainelAdmin(Request $request)
    {
        $usuario = $request->attributes->get('usuario');
        $admin = $request->attributes->get('admin');

        return view('paineladmin', [
            'usuario' => $usuario,
            'admin' => $admin,
        ]);
    }
}
