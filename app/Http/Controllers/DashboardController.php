<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Identifica o perfil e direciona para a página correta
    public function index(Request $request): RedirectResponse
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return redirect()->route('login');
        }

        $isAdmin = Admin::where('usuario_id', $usuario->id)->exists();

        if ($isAdmin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('minha.area');
    }

    // Dashboard exclusivo do administrador
    public function adminDashboard(Request $request): View
    {
        $usuario = $request->attributes->get('usuario');

        return view('dashboard', [
            'usuario' => $usuario,
            'isAdmin' => true,
        ]);
    }

    // Área exclusiva do usuário comum
    public function minhaArea(Request $request): View
    {
        $usuario = $request->attributes->get('usuario');

        // Impede que administrador utilize a área comum
        if (Admin::where('usuario_id', $usuario->id)->exists()) {
            return redirect()->route('admin.dashboard');
        }

        return view('minha_area', [
            'usuario' => $usuario,
        ]);
    }
}
