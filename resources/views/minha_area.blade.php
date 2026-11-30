<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minha área | Robótica LMT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f7f7;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
        }

        .brand-icon {
            background: red;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .container-area {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            font-weight: bold;
        }

        .welcome p {
            color: #777;
            font-size: 13px;
        }

        .card-info {
            background: white;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 23px;
            height: 100%;
        }

        .card-info h3 {
            font-size: 15px;
            color: #777;
        }

        .card-info p {
            font-size: 12px;
            color: #999;
            margin: 0;
        }

        .profile {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #eee;
            margin-top: 25px;
        }

        .btn-red {
            background: red;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .btn-red:hover {
            background: #cc0000;
            color: white;
        }

        footer {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding: 20px;
            color: #999;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <header class="topbar">

        <div class="brand">
            <span class="brand-icon">R</span>

            <div>
                Robótica LMT
                <div style="font-size: 10px; color: red;">
                    SESI • Educação
                </div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger btn-sm">
                Sair
            </button>
        </form>

    </header>

    <main class="container-area">

        <section class="welcome">

            <h1>
                Olá, {{ $usuario->nome }}!
            </h1>

            <p>
                Bem-vindo à sua área pessoal do Robótica LMT.
                Aqui você acompanha suas atividades no laboratório.
            </p>

        </section>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="card-info">
                    <h3>Meus empréstimos</h3>
                    <p>
                        Consulte os materiais emprestados
                        e acompanhe suas devoluções.
                    </p>
                    <a href="{{ route('emprestimos') }}"
                       class="btn btn-red btn-sm mt-3">
                        Consultar empréstimos
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-info">
                    <h3>Meus pedidos</h3>
                    <p>
                        Acompanhe suas solicitações
                        realizadas no laboratório.
                    </p>
                    <a href="{{ route('pedidos') }}"
                       class="btn btn-red btn-sm mt-3">
                        Consultar pedidos
                    </a>
                </div>
            </div>

        </div>

        <section class="profile">

            <h5>Meus dados</h5>

            <hr>

            <p><strong>Nome:</strong> {{ $usuario->nome }}</p>

            <p><strong>E-mail:</strong> {{ $usuario->email }}</p>

            <p><strong>Perfil:</strong> Usuário comum</p>

        </section>

        <footer>
            © {{ date('Y') }} Robótica LMT • SESI Educação
        </footer>

    </main>

</body>
</html>
