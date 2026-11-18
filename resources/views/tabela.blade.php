@extends('layout.principal')

@section('titulo', 'tabela')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tabela de funcionários</h2>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Nome</th>
      <th scope="col">Email</th>
      <th scope="col">Cargo</th>
    </tr>
  </thead>
  <tbody>
    @foreach($dados as $d)
    <tr>
      <th scope="row">1</th>
      <td>{{ $d->nome }}</td>
      <td>{{ $d->email }}</td>
      <td>{{ $d->cargo }}</td>
    </tr>
    @endforeach
    </tr>
  </tbody>
</table>

@endsection
