<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Empréstimos | Robótica LMT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('emprestimo.css') }}">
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

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <span>⌂</span> Início
            </a>

            <a href="{{ route('materiais') }}" class="menu-link">
                <span>⬡</span> Materiais
            </a>

            <a href="{{ route('emprestimos') }}" class="menu-link active">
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
            <h1>Empréstimos</h1>

            <div class="user-area">
                <div class="avatar">H</div>
                <div>
                    <strong>Usuário</strong>
                    <small>{{ $isAdmin ? 'Administrador' : 'Usuário' }}</small>
                </div>
            </div>
        </header>

        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h2>Controle de Empréstimos</h2>
                    <p>Consulte e acompanhe os empréstimos de materiais do laboratório.</p>
                </div>

                @if ($isAdmin)
                    <a href="{{ route('emprestimos.create') }}" class="btn-new">+ Novo empréstimo</a>
                @endif
            </div>

            <div class="filters">
                <input
                    type="search"
                    id="busca"
                    class="form-control search-input"
                    placeholder="Buscar material ou responsável..."
                >

                <select id="filtroStatus" class="form-select status-select">
                    <option value="">Todos os status</option>
                    <option value="Ativo">Ativo</option>
                    <option value="Pendente">Pendente</option>
                    <option value="Devolvido">Devolvido</option>
                </select>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table align-middle" id="tabelaEmprestimos">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Material</th>
                                <th>Quantidade</th>
                                <th>Responsável</th>
                                <th>Retirada</th>
                                <th>Devolução prevista</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($emprestimos as $emprestimo)
                                @php($status = ucfirst(strtolower($emprestimo->status)))
                                @foreach ($emprestimo->itens as $item)
                                    <tr data-status="{{ $status }}">
                                        <td>EMP-{{ str_pad((string) $emprestimo->id, 3, '0', STR_PAD_LEFT) }}</td>
                                        <td class="material-name">{{ $item->material?->nome }}</td>
                                        <td>{{ $item->quantidade }}</td>
                                        <td>{{ $emprestimo->usuario?->nome }}</td>
                                        <td>{{ $emprestimo->data_emprestimo->format('d/m/Y') }}</td>
                                        <td>{{ $emprestimo->data_devolucao?->format('d/m/Y') ?? '—' }}</td>
                                        <td><span class="status {{ strtolower($status) === 'devolvido' ? 'returned' : (strtolower($status) === 'pendente' ? 'pending' : 'active') }}">{{ $status }}</span></td>
                                        <td><span class="text-muted">—</span></td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr><td colspan="8" class="text-center text-muted">Nenhum empréstimo encontrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div id="semResultados" class="empty-state d-none">
                        Nenhum empréstimo encontrado.
                    </div>
                </div>
            </div>

</section>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('emprestimo.js') }}"></script>

</body>
</html>