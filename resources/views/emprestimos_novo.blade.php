<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo empréstimo | Robótica LMT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('emprestimo.css') }}">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon">▣</div><div><strong>Robótica LMT</strong><small>SESI LAB</small></div></div>
        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-link"><span>⌂</span> Início</a>
            <a href="{{ route('materiais') }}" class="menu-link"><span>⬡</span> Materiais</a>
            <a href="{{ route('emprestimos') }}" class="menu-link active"><span>▤</span> Empréstimos</a>
            <a href="{{ route('pedidos') }}" class="menu-link"><span>☷</span> Pedidos</a>
        </nav>
        <div class="sidebar-footer"><small>UNIDADE LMT</small><strong>Lab de Tecnologias</strong></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><h1>Novo empréstimo</h1><div class="user-area"><div class="avatar">{{ mb_substr($usuario->nome, 0, 1) }}</div><div><strong>{{ $usuario->nome }}</strong><small>Administrador</small></div></div></header>
        <section class="page-content">
            <div class="page-heading"><div><h2>Registrar empréstimo</h2><p>Selecione o usuário, o material e a quantidade solicitada.</p></div></div>
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <div class="table-card p-4">
                <form method="POST" action="{{ route('emprestimos.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label for="id_usuario" class="form-label">Usuário</label><select id="id_usuario" name="id_usuario" class="form-select" required><option value="">Selecione</option>@foreach ($usuarios as $usuarioDisponivel)<option value="{{ $usuarioDisponivel->id }}" @selected(old('id_usuario') == $usuarioDisponivel->id)>{{ $usuarioDisponivel->nome }} — {{ $usuarioDisponivel->email }}</option>@endforeach</select>@error('id_usuario')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_material" class="form-label">Material</label><select id="id_material" name="id_material" class="form-select" required><option value="">Selecione</option>@foreach ($materiais as $material)<option value="{{ $material->id }}" @selected(old('id_material') == $material->id)>{{ $material->codigo }} — {{ $material->nome }} ({{ $material->quantidade_disponivel }} disponíveis)</option>@endforeach</select>@if ($materiais->isEmpty())<div class="form-text">Não há materiais com estoque disponível.</div>@endif @error('id_material')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="quantidade" class="form-label">Quantidade</label><input type="number" min="1" id="quantidade" name="quantidade" class="form-control" value="{{ old('quantidade', 1) }}" required>@error('quantidade')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="data_emprestimo" class="form-label">Data do empréstimo</label><input type="datetime-local" id="data_emprestimo" name="data_emprestimo" class="form-control" value="{{ old('data_emprestimo', now()->format('Y-m-d\TH:i')) }}" required>@error('data_emprestimo')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="data_devolucao" class="form-label">Data prevista de devolução</label><input type="datetime-local" id="data_devolucao" name="data_devolucao" class="form-control" value="{{ old('data_devolucao') }}">@error('data_devolucao')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="status" class="form-label">Status</label><select id="status" name="status" class="form-select" required>@foreach (['Ativo', 'Pendente', 'Devolvido'] as $status)<option value="{{ $status }}" @selected(old('status', 'Ativo') === $status)>{{ $status }}</option>@endforeach</select>@error('status')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-12"><label for="observacao" class="form-label">Observação</label><textarea id="observacao" name="observacao" class="form-control" rows="3">{{ old('observacao') }}</textarea>@error('observacao')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                        <a href="{{ route('emprestimos') }}" class="btn btn-outline-secondary">Voltar</a>
                        <a href="{{ route('emprestimos') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-danger" @disabled($materiais->isEmpty())>Cadastrar</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>
