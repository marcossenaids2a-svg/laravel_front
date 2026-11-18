<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginDoisController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PedidoController;
use App\Http\Middleware\Logado_adminMiddleware;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Models\UsuarioToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

// ======================================
// ROTAS PÚBLICAS
// ======================================

Route::get('/', [LoginController::class, 'index'])
    ->name('login');

Route::get('/login', [LoginController::class, 'index']);

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.entrar');

Route::get('/login_teste', [LoginDoisController::class, 'mostrarLogin'])
    ->name('login_teste');

// ======================================
// ROTAS QUE EXIGEM LOGIN
// ======================================

Route::middleware([LogadoWebMiddleware::class])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Home
    Route::get('/home', [HomeController::class, 'mostrarHome'])
        ->name('home');

    // Materiais
    Route::get('/materiais', [MaterialController::class, 'index'])
        ->name('materiais');

    // Empréstimos
    Route::get('/emprestimos', [EmprestimoController::class, 'index'])
        ->name('emprestimos');

    // Pedidos
    Route::get('/pedidos', [PedidoController::class, 'index'])
        ->name('pedidos');

    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', function (Request $request) {

        $usuario_id = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        UsuarioToken::where('usuario_id', $usuario_id)
            ->where('token', $token)
            ->delete();

        return redirect()->route('login')
            ->withCookie(cookie()->forget('usuario_id'))
            ->withCookie(cookie()->forget('token'));

    })->name('logout');

    // ======================================
    // ROTAS EXCLUSIVAS DO ADMINISTRADOR
    // ======================================

    Route::middleware([Logado_adminMiddleware::class])->group(function () {

        // Painel administrativo
        Route::get('/paineladmin', [AdminController::class, 'mostrarPainelAdmin'])->name('paineladmin');

        // Cadastro de funcionário - SOMENTE ADMIN
        Route::get('/cadastrar_funcionario', [FuncionarioController::class, 'index'])->name('funcionario.index');

        // Salvar funcionário
        Route::post('/cadastrar_funcionario', [FuncionarioController::class, 'cadastrar'])->name('funcionario.cadastrar');


        Route::get('/tabela', [UsuarioController::class, 'tabela_html'])->middleware([Logado_adminMiddleware::class])->name('tabela');
    });
});
