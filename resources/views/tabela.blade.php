@extends('layout.principal')

@section('title', 'Funcionários')

@section('content')

<div class="container mt-4">

    <h2 class="text-center mb-4">Tabela de Funcionários</h2>

    <!-- TABELA -->
    <div class="table-responsive">

        <table class="table table-striped table-hover" data-bs-theme="dark">

            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Cargo</th>
                    <th scope="col">Imagem</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse($dados as $d)

                    <tr>

                        <td>{{ $d->nome }}</td>

                        <td>{{ $d->email }}</td>

                        <td>{{ $d->cargo }}</td>

                        <td>
                            @if($d->imagem)

                                <img
                                    src="{{ Storage::disk('public')->url($d->imagem) }}"
                                    alt="Imagem de {{ $d->nome }}"
                                    width="60"
                                    height="60"
                                    style="object-fit: cover; border-radius: 50%;">

                            @else

                                Sem imagem

                            @endif
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('funcionario.editar', $d) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Editar
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger js-excluir-funcionario"
                                    data-id="{{ $d->id }}"
                                    data-url="{{ route('funcionario.deletar') }}">

                                    Excluir

                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Não há funcionários cadastrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- CARDS DOS FUNCIONÁRIOS -->
    <h2 class="text-center mt-5 mb-4">
        Funcionários cadastrados
    </h2>

    <div class="row mt-3 justify-content-center">

        @forelse($dados as $d)

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">

                <div class="card h-100 shadow">

                    @if($d->imagem)

                        <img
                            src="{{ Storage::disk('public')->url($d->imagem) }}"
                            class="card-img-top"
                            alt="Imagem de {{ $d->nome }}"
                            style="height: 200px; object-fit: cover;">

                    @else

                        <div class="bg-secondary text-white d-flex justify-content-center align-items-center"
                             style="height: 200px;">

                            Sem imagem

                        </div>

                    @endif

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $d->nome }}
                        </h5>

                        <p class="card-text">
                            <strong>Email:</strong>
                            {{ $d->email }}
                        </p>

                        <p class="card-text">
                            <strong>Cargo:</strong>
                            {{ $d->cargo }}
                        </p>

                        <div class="d-flex gap-2 mt-3">

                            <a href="{{ route('funcionario.editar', $d) }}"
                               class="btn btn-sm btn-outline-primary">

                                Editar

                            </a>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger js-excluir-funcionario"
                                data-id="{{ $d->id }}"
                                data-url="{{ route('funcionario.deletar') }}">

                                Excluir

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center text-muted">

                Não há funcionários cadastrados.

            </div>

        @endforelse

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('tabela.js') }}" defer></script>
@endpush
