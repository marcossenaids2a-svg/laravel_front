@extends('layout.principal')

@section('title', 'Editar Material')

@section('content')

    <div class="row justify-content-center d-flex">

        <div class="col-10 rounded shadow-lg p-3 mb-5 mt-4 bg-body-tertiary">

            <h2 class="text-center mt-4">Editar Material</h2>

            <div id="formEditarMaterial" data-url="{{ url('/api/alterar_material/'.$material->id) }}">

                <input type="hidden" id="id_material" value="{{ $material->id }}">

                <div class="row justify-content-center d-flex">

                    <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                        <label for="codigo" class="form-label">Código</label>
                        <input type="text" class="form-control form-control-sm" id="codigo" name="codigo" value="{{ $material->codigo }}" required>
                    </div>

                    <div class="col-lg-8 col-md-6 col-sm-12 mt-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control form-control-sm" id="nome" name="nome" value="{{ $material->nome }}" required>
                    </div>

                    <div class="col-12 mt-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control form-control-sm" id="descricao" name="descricao" rows="3">{{ $material->descricao }}</textarea>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                        <label for="id_categoria" class="form-label">Categoria</label>
                        <select class="form-select form-select-sm" id="id_categoria" name="id_categoria" required>
                            <option value="">Selecione uma categoria</option>

                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected($material->id_categoria == $categoria->id)>
                                    {{ $categoria->nome }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                        <label for="id_localizacao" class="form-label">Localização</label>
                        <select class="form-select form-select-sm" id="id_localizacao" name="id_localizacao" required>
                            <option value="">Selecione uma localização</option>

                            @foreach ($localizacoes as $localizacao)
                                <option value="{{ $localizacao->id }}" @selected($material->id_localizacao == $localizacao->id)>
                                    {{ $localizacao->nome }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                        <label for="quantidade" class="form-label">Quantidade total</label>
                        <input type="number" min="0" class="form-control form-control-sm" id="quantidade" name="quantidade" value="{{ $material->quantidade }}" required>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                        <label for="quantidade_disponivel" class="form-label">Quantidade disponível</label>
                        <input type="number" min="0" class="form-control form-control-sm" id="quantidade_disponivel" name="quantidade_disponivel" value="{{ $material->quantidade_disponivel }}" required>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                        <label for="quantidade_minima" class="form-label">Quantidade mínima</label>
                        <input type="number" min="0" class="form-control form-control-sm" id="quantidade_minima" name="quantidade_minima" value="{{ $material->quantidade_minima }}" required>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                        <label for="estado" class="form-label">Estado</label>
                        <input type="text" class="form-control form-control-sm" id="estado" name="estado" value="{{ $material->estado }}" required>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                        <label for="tipo_material" class="form-label">Tipo de material</label>
                        <input type="text" class="form-control form-control-sm" id="tipo_material" name="tipo_material" value="{{ $material->tipo_material }}" required>
                    </div>

                    <div class="col-12 mt-3">

                        <label class="form-label d-block">Foto atual</label>

                        @if ($material->imagem)

                            <img src="{{ asset('storage/'.$material->imagem) }}"
                                alt="Foto atual do material"
                                width="120"
                                height="120"
                                style="object-fit: cover; border-radius: 10px;">

                        @else

                            <p class="text-muted">Este material ainda não possui foto.</p>

                        @endif

                        <label for="imagem" class="form-label d-block mt-3">Selecionar nova foto</label>

                        <input type="file"
                            class="form-control form-control-sm"
                            id="imagem"
                            name="imagem"
                            accept=".jpg,.jpeg,.png,.webp"
                            @required(!$material->imagem)>

                        <div class="mt-3 text-center">
                            <img id="previewImagem"
                                src=""
                                alt="Prévia da nova imagem"
                                style="display:none; width:120px; height:120px; object-fit:cover; border-radius:10px;">
                        </div>

                    </div>

                    <div class="col-12 mt-4 justify-content-center d-flex gap-2">

                        <a href="{{ route('materiais') }}" class="btn btn-outline-secondary btn-sm">
                            Cancelar
                        </a>

                        <button type="button" id="editar" class="btn btn-danger btn-sm">
                            Salvar alterações
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection