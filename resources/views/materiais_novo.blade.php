<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo material | Robótica LMT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('materiais.css') }}">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon">▣</div><div><strong>Robótica LMT</strong><small>SESI LAB</small></div></div>
        <p class="menu-label">MENU PRINCIPAL</p>
        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-link"><span>⌂</span> Início</a>
            <a href="{{ route('materiais') }}" class="menu-link active"><span>⬡</span> Materiais</a>
            <a href="{{ route('emprestimos') }}" class="menu-link"><span>▤</span> Empréstimos</a>
            <a href="{{ route('pedidos') }}" class="menu-link"><span>☷</span> Pedidos</a>
        </nav>
        <div class="sidebar-footer"><small>UNIDADE LMT</small><strong>Lab de Tecnologias</strong></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><h1>Novo material</h1><div class="user-area"><div class="avatar">{{ mb_substr($usuario->nome, 0, 1) }}</div><div><strong>{{ $usuario->nome }}</strong><small>Administrador</small></div></div></header>
        <section class="page-content">
            <div class="page-heading"><div><h2>Cadastrar material</h2><p>Preencha os dados do material para adicioná-lo ao inventário.</p></div></div>
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <div class="table-card p-4">
                <form method="POST" action="{{ route('materiais.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4"><label for="codigo" class="form-label">Código</label><input id="codigo" name="codigo" class="form-control" value="{{ old('codigo') }}" required>@error('codigo')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-8"><label for="nome" class="form-label">Nome</label><input id="nome" name="nome" class="form-control" value="{{ old('nome') }}" required>@error('nome')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-12"><label for="descricao" class="form-label">Descrição</label><textarea id="descricao" name="descricao" class="form-control" rows="3">{{ old('descricao') }}</textarea>@error('descricao')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_categoria" class="form-label">Categoria</label><select id="id_categoria" name="id_categoria" class="form-select" required><option value="">Selecione</option>@foreach ($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(old('id_categoria') == $categoria->id)>{{ $categoria->nome }}</option>@endforeach</select>@error('id_categoria')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_localizacao" class="form-label">Localização</label><select id="id_localizacao" name="id_localizacao" class="form-select" required><option value="">Selecione</option>@foreach ($localizacoes as $localizacao)<option value="{{ $localizacao->id }}" @selected(old('id_localizacao') == $localizacao->id)>{{ $localizacao->nome }}</option>@endforeach</select>@error('id_localizacao')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="quantidade" class="form-label">Quantidade total</label><input type="number" min="0" id="quantidade" name="quantidade" class="form-control" value="{{ old('quantidade', 0) }}" required>@error('quantidade')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="quantidade_disponivel" class="form-label">Quantidade disponível</label><input type="number" min="0" id="quantidade_disponivel" name="quantidade_disponivel" class="form-control" value="{{ old('quantidade_disponivel', 0) }}" required>@error('quantidade_disponivel')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label for="quantidade_minima" class="form-label">Quantidade mínima</label><input type="number" min="0" id="quantidade_minima" name="quantidade_minima" class="form-control" value="{{ old('quantidade_minima', 0) }}" required>@error('quantidade_minima')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="estado" class="form-label">Estado</label><input id="estado" name="estado" class="form-control" value="{{ old('estado', 'Disponível') }}" required>@error('estado')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="tipo_material" class="form-label">Tipo de material</label><input id="tipo_material" name="tipo_material" class="form-control" value="{{ old('tipo_material') }}">@error('tipo_material')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                        <a href="{{ route('materiais') }}" class="btn btn-outline-secondary">Voltar</a>
                        <a href="{{ route('materiais') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-danger">Cadastrar</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>
