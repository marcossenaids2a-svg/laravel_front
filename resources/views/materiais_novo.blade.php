@extends('layout.principal')

@section('title', 'Cadastro de Material')

@section('content')

    <div class="row justify-content-center d-flex">

        <div class="col-10 rounded shadow-lg p-3 mb-5 mt-4 bg-body-tertiary">

            <h2 class="text-center mt-4">Cadastro de Material</h2>

            <div class="row justify-content-center d-flex">

                <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="text" class="form-control form-control-sm" id="codigo" name="codigo" placeholder="Digite o código">
                </div>

                <div class="col-lg-8 col-md-6 col-sm-12 mt-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control form-control-sm" id="nome" name="nome" placeholder="Digite o nome do material">
                </div>

                <div class="col-12 mt-3">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control form-control-sm" id="descricao" name="descricao" rows="3" placeholder="Digite a descrição do material"></textarea>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                    <label for="id_categoria" class="form-label">Categoria</label>
                    <select class="form-select form-select-sm" id="id_categoria" name="id_categoria">
                        <option value="">Selecione uma categoria</option>

                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}">
                                {{ $categoria->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                    <label for="id_localizacao" class="form-label">Localização</label>
                    <select class="form-select form-select-sm" id="id_localizacao" name="id_localizacao">
                        <option value="">Selecione uma localização</option>

                        @foreach ($localizacoes as $localizacao)
                            <option value="{{ $localizacao->id }}">
                                {{ $localizacao->nome }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                    <label for="quantidade" class="form-label">Quantidade total</label>
                    <input type="number" min="0" class="form-control form-control-sm" id="quantidade" name="quantidade" placeholder="Quantidade total">
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                    <label for="quantidade_disponivel" class="form-label">Quantidade disponível</label>
                    <input type="number" min="0" class="form-control form-control-sm" id="quantidade_disponivel" name="quantidade_disponivel" placeholder="Quantidade disponível">
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                    <label for="quantidade_minima" class="form-label">Quantidade mínima</label>
                    <input type="number" min="0" class="form-control form-control-sm" id="quantidade_minima" name="quantidade_minima" placeholder="Quantidade mínima">
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                    <label for="estado" class="form-label">Estado</label>
                    <input type="text" class="form-control form-control-sm" id="estado" name="estado" value="Disponível">
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 mt-3">
                    <label for="tipo_material" class="form-label">Tipo de material</label>
                    <input type="text" class="form-control form-control-sm" id="tipo_material" name="tipo_material" placeholder="Digite o tipo de material">
                </div>

                <div class="col-12 mt-3">
                    <label for="imagem" class="form-label">Foto do material</label>
                    <input type="file" class="form-control form-control-sm" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="col-12 mt-3 text-center">
                    <img id="previewImagem" src="" alt="Prévia da imagem" style="display:none; width:120px; height:120px; object-fit:cover; border-radius:10px;">
                </div>

                <div class="col-4 mt-3 justify-content-center d-flex">
                    <button type="button" id="cadastrar" class="btn btn-danger margin-auto">
                        Cadastrar Material
                    </button>
                </div>

            </div>

        </div>

    </div>

@endsection