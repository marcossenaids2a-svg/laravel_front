<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Robótica LMT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4 rounded border p-4 shadow-sm">
                <h1 class="h3 mb-4 text-center">Robótica LMT</h1>

                <form method="POST" action="{{ route('login.entrar') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input id="email" name="email" type="email" class="form-control"
                            value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input id="senha" name="senha" type="password" class="form-control"
                            autocomplete="current-password" required>
                    </div>

                    @if ($errors->any())
                        <p class="text-danger" role="alert">{{ $errors->first() }}</p>
                    @endif

                    <button type="submit" class="btn btn-danger w-100">Entrar</button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
