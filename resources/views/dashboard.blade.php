
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Robótica LMT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
</head>

<body>

@php
    $isAdmin = $isAdmin ?? false;
    $nomeUsuario = $usuario->nome ?? session('usuario_nome', 'Usuário');
    $primeiraLetra = strtoupper(mb_substr($nomeUsuario, 0, 1, 'UTF-8'));
@endphp

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">R</div>

            <div>
                <strong>Robótica LMT</strong>
                <small>SESI • Educação</small>
            </div>
        </div>

        <p class="menu-label">MENU PRINCIPAL</p>

        <a href="{{ route('dashboard') }}"
           class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>▦</span> Visão geral
        </a>

        <a href="{{ route('materiais') }}"
           class="menu-link {{ request()->routeIs('materiais*') ? 'active' : '' }}">
            <span>▤</span> Materiais
        </a>

        <a href="{{ route('emprestimos') }}"
           class="menu-link {{ request()->routeIs('emprestimos*') ? 'active' : '' }}">
            <span>⇄</span> Empréstimos
        </a>

        <a href="{{ route('pedidos') }}"
           class="menu-link {{ request()->routeIs('pedidos*') ? 'active' : '' }}">
            <span>☷</span> Pedidos
        </a>

        <!-- MENU EXCLUSIVO DO ADMIN -->
        @if($isAdmin)

            <p class="menu-label mt-4">ADMINISTRAÇÃO</p>

            <a href="{{ route('funcionario.index') }}"
               class="menu-link {{ request()->routeIs('funcionario.*') ? 'active' : '' }}">
                <span>＋</span> Cadastrar funcionário
            </a>

            <a href="{{ route('paineladmin') }}"
               class="menu-link {{ request()->routeIs('paineladmin*') ? 'active' : '' }}">
                <span>⚙</span> Painel administrativo
            </a>

            <a href="{{ route('listar_usuarios') }}"
               class="menu-link {{ request()->routeIs('listar_usuarios*') ? 'active' : '' }}">
                <span>♙</span> Gerenciar usuários
            </a>

        @endif

        <!-- INFORMAÇÕES DO USUÁRIO -->
        <div class="sidebar-bottom">

            <div class="user-info">

                <div class="avatar">
                    {{ $primeiraLetra }}
                </div>

                <div>
                    <strong>{{ $nomeUsuario }}</strong>

                    <small>
                        {{ $isAdmin ? 'Administrador' : 'Usuário comum' }}
                    </small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-link">
                    ↪ Sair do sistema
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <span class="breadcrumb-text">Robótica LMT /</span>
                <strong>Visão geral</strong>
            </div>

            <span class="system-status">
                ● Sistema ativo
            </span>

        </header>

        <section class="page-content">

            <!-- MENSAGENS DO LARAVEL -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- BOAS-VINDAS -->
            <div class="welcome-section">

                <div>

                    <h1>Olá, {{ $nomeUsuario }}!</h1>

                    @if($isAdmin)
                        <p>
                            Bem-vindo ao painel administrativo do Robótica LMT.
                            Gerencie os materiais e acompanhe as atividades
                            do laboratório.
                        </p>
                    @else
                        <p>
                            Bem-vindo ao sistema de gerenciamento de materiais.
                            Consulte os materiais, empréstimos e pedidos
                            disponíveis.
                        </p>
                    @endif

                </div>

                <span class="date-label {{ $isAdmin ? 'admin-label' : 'user-label' }}">
                    {{ $isAdmin ? 'ADMINISTRADOR' : 'USUÁRIO COMUM' }}
                </span>

            </div>

            <!-- CARDS DE INFORMAÇÕES -->
            <div class="stats-grid">

                <article class="stat-card">
                    <span class="stat-icon red">▤</span>
                    <p>Total de materiais</p>
                    <h2>{{ $totalMateriais ?? 0 }}</h2>
                    <small>Materiais cadastrados</small>
                </article>

                <article class="stat-card">
                    <span class="stat-icon blue">⇄</span>
                    <p>Empréstimos ativos</p>
                    <h2>{{ $emprestimosAtivos ?? 0 }}</h2>
                    <small>Em andamento</small>
                </article>

                <article class="stat-card">
                    <span class="stat-icon orange">☷</span>
                    <p>Pedidos pendentes</p>
                    <h2>{{ $pedidosPendentes ?? 0 }}</h2>
                    <small>Aguardando análise</small>
                </article>

                <article class="stat-card">
                    <span class="stat-icon green">⚙</span>
                    <p>Em manutenção</p>
                    <h2>{{ $materiaisManutencao ?? 0 }}</h2>
                    <small>Materiais em reparo</small>
                </article>

            </div>

            <!-- CONTEÚDO E ACESSOS -->
            <div class="content-grid">

                <!-- VISÃO DO ESTOQUE -->
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>Gerenciamento do laboratório</h3>
                            <p>Acompanhe os recursos disponíveis no sistema.</p>
                        </div>
                    </div>

                    <div class="profile-content">

                        <h5>Controle de materiais</h5>

                        <p>
                            O sistema permite consultar os materiais cadastrados,
                            verificar sua disponibilidade e acompanhar
                            as movimentações do laboratório.
                        </p>

                        <a href="{{ route('materiais') }}" class="btn btn-danger">
                            Consultar materiais
                        </a>

                    </div>

                </section>

                <!-- ACESSO RÁPIDO -->
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>Acesso rápido</h3>
                            <p>Navegue pelo sistema</p>
                        </div>
                    </div>

                    <a href="{{ route('materiais') }}" class="quick-link">
                        <span class="quick-icon">＋</span>
                        <span>
                            <strong>Materiais</strong>
                            <small>Consultar o inventário</small>
                        </span>
                        <span class="arrow">›</span>
                    </a>

                    <a href="{{ route('emprestimos') }}" class="quick-link">
                        <span class="quick-icon">⇄</span>
                        <span>
                            <strong>Empréstimos</strong>
                            <small>Consultar empréstimos</small>
                        </span>
                        <span class="arrow">›</span>
                    </a>

                    <a href="{{ route('pedidos') }}" class="quick-link">
                        <span class="quick-icon">☷</span>
                        <span>
                            <strong>Pedidos</strong>
                            <small>Consultar solicitações</small>
                        </span>
                        <span class="arrow">›</span>
                    </a>

                    @if($isAdmin)

                        <a href="{{ route('funcionario.index') }}" class="quick-link">
                            <span class="quick-icon">＋</span>
                            <span>
                                <strong>Cadastrar funcionário</strong>
                                <small>Adicionar funcionário ao sistema</small>
                            </span>
                            <span class="arrow">›</span>
                        </a>

                        <a href="{{ route('paineladmin') }}" class="quick-link">
                            <span class="quick-icon">⚙</span>
                            <span>
                                <strong>Painel administrativo</strong>
                                <small>Gerenciar o sistema</small>
                            </span>
                            <span class="arrow">›</span>
                        </a>

                        <a href="{{ route('listar_usuarios') }}" class="quick-link">
                            <span class="quick-icon">♙</span>
                            <span>
                                <strong>Gerenciar usuários</strong>
                                <small>Consultar usuários cadastrados</small>
                            </span>
                            <span class="arrow">›</span>
                        </a>

                    @endif

                </section>

            </div>

            <!-- CONTEÚDO EXCLUSIVO DE CADA PERFIL -->
            @if($isAdmin)

                <section class="panel profile-panel">

                    <div class="panel-header">
                        <div>
                            <h3>Área administrativa</h3>
                            <p>Funcionalidades disponíveis para administradores.</p>
                        </div>
                    </div>

                    <div class="profile-content">

                        <h5>Bem-vindo, administrador!</h5>

                        <p>
                            Você possui permissões administrativas no sistema
                            Robótica LMT. Acesse o painel administrativo para
                            gerenciar os usuários e acompanhar as atividades
                            do laboratório.
                        </p>

                        <a href="{{ route('paineladmin') }}" class="btn btn-danger">
                            Acessar administração
                        </a>

                    </div>

                </section>

            @else

                <section class="panel profile-panel">

                    <div class="panel-header">
                        <div>
                            <h3>Área do usuário</h3>
                            <p>Informações e orientações para usuários comuns.</p>
                        </div>
                    </div>

                    <div class="profile-content">

                        <h5>Bem-vindo ao laboratório!</h5>

                        <p>
                            Por meio do sistema, você pode consultar os materiais
                            disponíveis, acompanhar seus empréstimos e verificar
                            suas solicitações de pedidos.
                        </p>

                        <a href="{{ route('materiais') }}" class="btn btn-danger">
                            Consultar materiais
                        </a>

                    </div>

                </section>

            @endif

            <!-- AVISO FINAL -->
            <div class="demo-notice">

                @if($isAdmin)

                    <strong>Área administrativa:</strong>

                    Você está conectado com permissões de administrador
                    no sistema Robótica LMT.

                @else

                    <strong>Área do usuário:</strong>

                    Você está conectado como usuário comum e possui acesso
                    às funcionalidades disponíveis para seu perfil.

                @endif

            </div>

            <!-- RODAPÉ -->
            <footer class="dashboard-footer">
                <p>
                    © {{ date('Y') }} Robótica LMT • SESI Educação
                </p>
            </footer>

        </section>

    </main>

</div>

<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if($isAdmin)
    <script src="{{ asset('admin.js') }}"></script>
@else
    <script src="{{ asset('dashboard.js') }}"></script>
@endif

</body>
</html>
