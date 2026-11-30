@extends('layout.principal')

@section('page-title', 'Cadastro de Funcionário')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h4 id="formFuncionarioTitulo" class="mb-0 text-center">Cadastro de Funcionário</h4>
                </div>

                <div class="card-body p-4">

                    <form id="formFuncionario"
                          action="{{ route('funcionario.cadastrar') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate
                          data-resource-url="{{ url('/funcionarios') }}"
                          data-list-page-url="{{ route('tabela') }}"
                          data-edit-id="{{ request('editar') }}">

                        @csrf

                        <input type="hidden" id="funcionario_id">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome completo</label>
                                <input type="text" class="form-control"
                                       id="nome" name="nome"
                                       placeholder="Digite o nome"
                                       maxlength="255" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control"
                                       id="email" name="email"
                                       placeholder="Digite o e-mail"
                                       maxlength="255" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="cargo" class="form-label">Cargo</label>
                                <input type="text" class="form-control"
                                       id="cargo" name="cargo"
                                       placeholder="Digite o cargo"
                                       maxlength="100" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="imagem" class="form-label">Foto do funcionário</label>
                                <input class="form-control"
                                       type="file"
                                       id="imagem"
                                       name="imagem"
                                       accept=".jpg,.jpeg,.png,.webp">
                            </div>

                            <div class="col-12 mb-3 text-center">
                                <img id="previewImagem"
                                     src=""
                                     alt="Prévia da imagem"
                                     style="display:none; width:120px; height:120px; object-fit:cover; border-radius:50%;">
                            </div>

                            <div class="col-12">
                                <div id="camposSenha" class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="senha" class="form-label">Senha</label>
                                        <input type="password" class="form-control"
                                               id="senha" name="senha"
                                               minlength="6"
                                               autocomplete="new-password" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                                        <input type="password" class="form-control"
                                               id="confirmar_senha"
                                               name="confirmar_senha"
                                               minlength="6"
                                               autocomplete="new-password" required>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-outline-secondary">Voltar</a>

                            <div class="d-flex gap-2">
                                <button type="button"
                                        id="cancelarEdicao"
                                        class="btn btn-outline-secondary"
                                        style="display:none;">
                                    Cancelar edição
                                </button>

                                <button type="submit"
                                        id="enviarFuncionario"
                                        class="btn btn-primary px-4">
                                    Cadastrar funcionário
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('cadastro_funcionario.js') }}" defer></script>
@endpush
