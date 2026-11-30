@extends('layout.principal')

@section('title', 'Editar Funcionário')
@section('page-title', 'Editar Funcionário')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 id="formFuncionarioTitulo" class="mb-0 text-center">Editar Funcionário</h4>
                </div>

                <div class="card-body p-4">
                    <form id="formFuncionario"
                          action="{{ route('funcionario.atualizar', $funcionario) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate
                          data-resource-url="{{ url('/funcionarios') }}"
                          data-list-page-url="{{ route('tabela') }}"
                          data-original-image-url="{{ $funcionario->imagem ? Storage::disk('public')->url($funcionario->imagem) : '' }}"
                          data-edit-id="{{ $funcionario->id }}">

                        @csrf
                        <input type="hidden" id="funcionario_id" value="{{ $funcionario->id }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome completo</label>
                                <input type="text"
                                       class="form-control"
                                       id="nome"
                                       name="nome"
                                       value="{{ $funcionario->nome }}"
                                       maxlength="255"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       value="{{ $funcionario->email }}"
                                       maxlength="255"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="cargo" class="form-label">Cargo</label>
                                <input type="text"
                                       class="form-control"
                                       id="cargo"
                                       name="cargo"
                                       value="{{ $funcionario->cargo }}"
                                       maxlength="100"
                                       required>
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
                                     src="{{ $funcionario->imagem ? Storage::disk('public')->url($funcionario->imagem) : '' }}"
                                     alt="Prévia da imagem"
                                     style="{{ $funcionario->imagem ? 'width:120px;height:120px;object-fit:cover;border-radius:50%;' : 'display:none;width:120px;height:120px;object-fit:cover;border-radius:50%;' }}">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a href="{{ route('tabela') }}"
                               class="btn btn-outline-secondary">
                                Voltar
                            </a>

                            <button type="submit"
                                    id="enviarFuncionario"
                                    class="btn btn-primary px-4">
                                Salvar alterações
                            </button>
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
