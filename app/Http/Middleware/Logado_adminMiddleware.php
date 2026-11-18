<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Admin;
use Symfony\Component\HttpFoundation\Response;

class Logado_adminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se existe usuário logado
        $usuario_id = $request->cookie('usuario_id');

        if (!$usuario_id) {
            return redirect()->route('login')
                ->with('error', 'Faça login para continuar.');
        }

        // Verifica se o usuário é administrador
        $admin = Admin::where('usuario_id', $usuario_id)->first();

        if (!$admin) {
            return redirect()->route('dashboard')
                ->with('error', 'Você não tem permissão para acessar esta página.');
        }

        // Permite continuar
        return $next($request);
    }
}
