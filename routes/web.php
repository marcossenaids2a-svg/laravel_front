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
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\Logado_adminMiddleware;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Models\UsuarioToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

    // Redireciona conforme o perfil
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Área individual do usuário
    Route::get('/minha-area', [DashboardController::class, 'minhaArea'])
        ->name('minha.area');

    // Materiais
    Route::get('/materiais', [MaterialController::class, 'index'])
        ->name('materiais');

    // Empréstimos
    Route::get('/emprestimos', [EmprestimoController::class, 'index'])
        ->name('emprestimos');

    // Pedidos
    Route::get('/pedidos', [PedidoController::class, 'index'])
        ->name('pedidos');

    // Home
    Route::get('/home', [HomeController::class, 'mostrarHome'])
        ->name('home');

    // Logout
    Route::post('/logout', function (Request $request) {

        $usuario_id = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        UsuarioToken::where('usuario_id', $usuario_id)
            ->where('token', $token)
            ->delete();

        return redirect('/login')
            ->withCookie(cookie()->forget('usuario_id'))
            ->withCookie(cookie()->forget('token'));

    })->name('logout');

    // ======================================
    // EXCLUSIVO DO ADMINISTRADOR
    // ======================================

    Route::middleware([Logado_adminMiddleware::class])->group(function () {

        // Dashboard administrativo
        Route::get('/admin/dashboard',
            [DashboardController::class, 'adminDashboard']
        )->name('admin.dashboard');

        // Painel administrativo
        Route::get('/paineladmin',
            [AdminController::class, 'mostrarPainelAdmin']
        )->name('paineladmin');

        // NOVO MATERIAL
        Route::get('/materiais/novo', [MaterialController::class, 'create'])->name('materiais.create');
        Route::post('/materiais/novo', [MaterialController::class, 'storeWeb'])->name('materiais.store');
        Route::get('/materiais/{material}/editar', [MaterialController::class, 'edit'])->name('materiais.edit');
        Route::delete('/materiais/{material}/deletar', [MaterialController::class, 'deleta_material'])->name('materiais.deletar');

        // NOVO EMPRÉSTIMO
        Route::get('/emprestimos/novo', [EmprestimoController::class, 'create'])->name('emprestimos.create');
        Route::post('/emprestimos/novo', [EmprestimoController::class, 'storeWeb'])->name('emprestimos.store');

        // Cadastro de funcionário
        Route::get('/cadastrar_funcionario',
            [FuncionarioController::class, 'index']
        )->name('funcionario.index');

        Route::post('/cadastrar_funcionario',
            [FuncionarioController::class, 'cadastrar']
        )->name('funcionario.cadastrar');

        Route::get('/funcionarios/{funcionario}/editar',
            [FuncionarioController::class, 'editar']
        )->name('funcionario.editar');

        Route::get('/funcionarios/{funcionario}',
            [FuncionarioController::class, 'show']
        )->name('funcionario.show');

        Route::put('/funcionarios/{funcionario}',
            [FuncionarioController::class, 'atualizar']
        )->name('funcionario.atualizar');

        // Gerenciar usuários
        Route::get('/tabela',
            [UsuarioController::class, 'tabela_html']
        )->name('tabela');

    });

});
