<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Materiais | Robótica LMT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('materiais.css') }}">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">▣</div>
            <div>
                <strong>Robótica LMT</strong>
                <small>SESI LAB</small>
            </div>
        </div>

        <p class="menu-label">MENU PRINCIPAL</p>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <span>⌂</span> Início
            </a>

            <a href="{{ route('materiais') }}" class="menu-link active">
                <span>⬡</span> Materiais
            </a>

            <a href="{{ route('emprestimos') }}" class="menu-link">
                <span>▤</span> Empréstimos
            </a>
             <a href="{{ route('pedidos') }}" class="menu-link">
            <span>☷</span> Pedidos
        </a>
        </nav>

        <div class="sidebar-footer">
            <small>UNIDADE LMT</small>
            <strong>Lab de Tecnologias</strong>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h1>Inventário de Materiais</h1>

            <div class="user-area">
                <div class="avatar">A</div>
                <div>
                    <strong>{{ $usuario->nome }}</strong>
                    <small>Robótica LMT</small>
                </div>
            </div>
        </header>

        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h2>Materiais do laboratório</h2>
                    <p>Consulte os equipamentos e componentes disponíveis para as atividades de robótica.</p>
                </div>

                <a href="{{ route('materiais.create') }}" class="btn-new">
                    + Novo material
                </a>
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <span class="summary-icon">▤</span>
                    <div>
                        <p>Total de materiais</p>
                        <h3 id="totalMateriais">{{ $materiais->count() }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <span class="summary-icon available-icon">✓</span>
                    <div>
                        <p>Disponíveis</p>
                        <h3 id="totalDisponiveis">{{ $materiais->sum('quantidade_disponivel') }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <span class="summary-icon loan-icon">⇄</span>
                    <div>
                        <p>Em uso / empréstimo</p>
                        <h3 id="totalEmprestados">{{ $materiais->sum(fn ($material) => $material->quantidade - $material->quantidade_disponivel) }}</h3>
                    </div>
                </div>
            </div>

            <div class="filters">
                <div class="search-box">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="buscaMaterial"
                        placeholder="Buscar por nome ou código..."
                    >
                </div>

                <select id="filtroCategoria" class="form-select">
                    <option value="">Categoria: Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->nome }}">{{ $categoria->nome }}</option>
                    @endforeach
                </select>

                <select id="filtroDisponibilidade" class="form-select">
                    <option value="">Disponibilidade: Todas</option>
                    <option value="disponivel">Dispon&#237;vel</option>
                    <option value="indisponivel">Em uso</option>
                </select>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table align-middle" id="tabelaMateriais">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nome do item</th>
                                <th>Categoria</th>
                                <th>Localização</th>
                                <th>Estoque</th>
                                <th>Disponíveis</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($materiais as $material)
                                @php($disponibilidade = $material->quantidade_disponivel > 0 ? 'disponivel' : 'indisponivel')
                                <tr data-categoria="{{ $material->categoria?->nome }}" data-disponibilidade="{{ $disponibilidade }}">
                                    <td>{{ $material->codigo }}</td>
                                    <td class="material-name">{{ $material->nome }}</td>
                                    <td><span class="category">{{ $material->categoria?->nome }}</span></td>
                                    <td>{{ $material->localizacao?->nome }}</td>
                                    <td>{{ $material->quantidade }} un.</td>
                                    <td>{{ $material->quantidade_disponivel }} un.</td>
                                    <td><span class="status {{ $material->quantidade_disponivel > 0 ? 'available' : 'in-use' }}">{{ $material->quantidade_disponivel > 0 ? 'Dispon&#237;vel' : 'Em uso' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">Nenhum material cadastrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div id="semResultados" class="empty-state d-none">
                        Nenhum material encontrado.
                    </div>
                </div>

                <div class="table-footer">
                    <span id="contadorMateriais">Exibindo {{ $materiais->count() }} materiais</span>
                    <span>Inventário atualizado</span>
                </div>
            </div>

</section>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('materiais.js') }}"></script>

</body>
</html>