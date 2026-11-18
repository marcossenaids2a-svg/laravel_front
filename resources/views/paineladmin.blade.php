<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            color: #1e293b;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #151b27;
            padding: 30px 20px;
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 50px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #ff3030;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .menu-label {
            color: #8490a3;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #aeb8c8;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            transition: .3s;
            font-size: 14px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #ff3030;
            color: white;
        }

        .menu-link i {
            font-size: 18px;
        }

        .main {
            margin-left: 260px;
            padding: 35px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .topbar h5 {
            font-weight: 800;
            margin-bottom: 5px;
        }

        .topbar p {
            color: #8490a3;
            font-size: 13px;
            margin: 0;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #ffe5e5;
            color: #ff3030;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-weight: 800;
        }

        .welcome-card {
            background: linear-gradient(120deg, #171e2c, #29364b);
            border-radius: 20px;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255, 48, 48, .15);
            border-radius: 50%;
            right: -60px;
            top: -100px;
        }

        .welcome-card h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: #c5ccda;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .welcome-card .btn {
            background: #ff3030;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .welcome-card .btn:hover {
            background: #e52222;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            height: 100%;
            border: 1px solid #edf0f4;
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
        }

        .info-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #fff0f0;
            color: #ff3030;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .info-card h6 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .info-card p {
            font-size: 13px;
            color: #8490a3;
            margin: 0;
            line-height: 1.6;
        }

        .footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #e5e9ef;
            color: #94a0b2;
            font-size: 12px;
            text-align: center;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .topbar {
                gap: 15px;
                flex-wrap: wrap;
            }

            .welcome-card {
                padding: 28px 22px;
            }

            .welcome-card h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- MENU LATERAL -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <span>ADMIN<span style="color:#ff3030;"> PANEL</span></span>
        </div>

        <div class="menu-label">Principal</div>

        <a href="{{ route('paineladmin') }}" class="menu-link active">
            <i class="bi bi-grid-1x2-fill"></i>
            Painel administrativo
        </a>

        <a href="{{ route('dashboard') }}" class="menu-link">
            <i class="bi bi-house-door"></i>
            Dashboard
        </a>

        <div class="menu-label">Gerenciamento</div>

        <a href="{{ route('tabela') }}" class="menu-link">
            <i class="bi bi-people"></i>
            Usuários
        </a>

        <a href="{{ route('funcionario.index') }}" class="menu-link">
            <i class="bi bi-person-plus"></i>
            Cadastrar funcionário
        </a>

        <div class="menu-label">Conta</div>

        <a href="{{ route('home') }}" class="menu-link">
            <i class="bi bi-arrow-left-circle"></i>
            Voltar ao sistema
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i>
                Sair da conta
            </button>
        </form>

    </aside>

    <!-- CONTEÚDO -->
    <main class="main">

        <div class="topbar">

            <div>
                <h5>Painel administrativo</h5>
                <p>Gerencie e acompanhe o sistema.</p>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr($usuario->nome, 0, 1)) }}
                </div>

                <div>
                    <strong style="font-size:13px;">{{ $usuario->nome }}</strong>
                    <p style="font-size:11px;color:#8490a3;margin:0;">Administrador</p>
                </div>
            </div>

        </div>

        <!-- BOAS-VINDAS -->
        <section class="welcome-card">

            <h2>Olá, {{ $usuario->nome }}! 👋</h2>

            <p>
                Bem-vindo ao painel administrativo.
                Aqui você pode gerenciar usuários, funcionários e acompanhar o sistema.
            </p>

            <a href="{{ route('tabela') }}" class="btn">
                <i class="bi bi-people me-2"></i>
                Gerenciar usuários
            </a>

        </section>

        <!-- GERENCIAMENTO -->
        <h5 class="section-title">Gerenciamento do sistema</h5>

        <div class="row g-4">

            <div class="col-md-6 col-xl-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h6>Usuários</h6>

                    <p>
                        Visualize e gerencie os usuários cadastrados no sistema.
                    </p>

                    <a href="{{ route('tabela') }}" class="btn btn-sm btn-outline-danger mt-3">
                        Acessar <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>

                    <h6>Funcionários</h6>

                    <p>
                        Cadastre novos funcionários e organize a equipe.
                    </p>

                    <a href="{{ route('funcionario.index') }}" class="btn btn-sm btn-outline-danger mt-3">
                        Cadastrar <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>

                    <h6>Dashboard</h6>

                    <p>
                        Acesse o painel principal e acompanhe as informações do sistema.
                    </p>

                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-danger mt-3">
                        Acessar <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer">
            © {{ date('Y') }} | Painel Administrativo. Todos os direitos reservados.
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
