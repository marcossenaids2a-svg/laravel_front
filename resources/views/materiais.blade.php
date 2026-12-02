@extends('layout.principal')

@section('title', 'Materiais')
@section('page-title', 'Inventário de materiais')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Materiais do laboratório</h1>
        <p class="text-muted mb-0">Consulte e gerencie os itens cadastrados.</p>
    </div>
    <a href="{{ route('materiais.create') }}" class="btn btn-sesi">
        <i class="fa-solid fa-plus me-1"></i> Novo material
    </a>
</div>

<div class="card card-clean mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-8">
                <label for="buscaMaterial" class="form-label">Pesquisar materiais</label>
                <input type="search" id="buscaMaterial" class="form-control" placeholder="Código, nome, categoria ou localização">
            </div>
            <div class="col-md-4">
                <label for="filtroEstado" class="form-label">Estado</label>
                <select id="filtroEstado" class="form-select">
                    <option value="">Todos os estados</option>
                    @foreach ($materiais->pluck('estado')->filter()->unique()->sort() as $estado)
                        <option value="{{ $estado }}">{{ $estado }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <strong>Materiais cadastrados</strong>
        <span class="badge text-bg-light" id="contadorMateriais">{{ $materiais->count() }} materiais</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="tabelaMateriais">
            <thead class="table-light">
                <tr>
                    <th>Foto</th><th>Código</th><th>Nome</th><th>Categoria</th><th>Localização</th>
                    <th>Quantidade</th><th>Disponível</th><th>Mínima</th><th>Estado</th><th>Tipo</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materiais as $material)
                    <tr data-estado="{{ $material->estado }}" data-delete-url="{{ url('/api/deletar_material/'.$material->id) }}">
                        <td>
                            @if ($material->imagem)
                                <img src="{{ asset('storage/'.$material->imagem) }}" alt="Foto de {{ $material->nome }}" width="48" height="48" class="rounded object-fit-cover">
                            @else
                                <span class="text-muted small">Sem foto</span>
                            @endif
                        </td>
                        <td>{{ $material->codigo }}</td>
                        <td>{{ $material->nome }}</td>
                        <td>{{ $material->categoria?->nome }}</td>
                        <td>{{ $material->localizacao?->nome }}</td>
                        <td>{{ $material->quantidade }}</td>
                        <td>{{ $material->quantidade_disponivel }}</td>
                        <td>{{ $material->quantidade_minima }}</td>
                        <td>{{ $material->estado }}</td>
                        <td>{{ $material->tipo_material }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('materiais.edit', $material) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar {{ $material->nome }}">Editar</a>
                            <button type="button" class="btn btn-sm btn-outline-danger excluirMaterial" aria-label="Excluir {{ $material->nome }}">Excluir</button>
                        </td>
                    </tr>
                @empty
                    <tr id="linhaVazia"><td colspan="11" class="text-center text-muted py-5">Nenhum material cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div id="semResultados" class="text-center text-muted py-4 d-none">Nenhum material encontrado.</div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('materiais.js') }}"></script>
@endpush
