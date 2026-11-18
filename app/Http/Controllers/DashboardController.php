<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Usuário identificado pelo middleware
        $usuario = $request->attributes->get('usuario');

        // Verificar se é administrador
        $isAdmin = $usuario !== null && Admin::where('usuario_id', $usuario->id)->exists();

        return view('dashboard', [
            'usuario' => $usuario,
            'isAdmin' => $isAdmin,
        ]);
    }
}
