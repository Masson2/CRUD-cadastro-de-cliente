<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>

    <link rel="stylesheet" href="{{ asset('css/styleLista.css') }}">
</head>

<body>

    @if(session('success'))
        <div class="sucesso">
            {{ session('success') }}
        </div>
    @endif

    @if(session('update'))
        <div class="atualizado">
            {{ session('update') }}
        </div>
    @endif

    @if(session('delete'))
        <div class="deletado">
            {{ session('delete') }}
        </div>
    @endif

    <div class="header">
        <h2>Clientes Cadastrados</h2>

        <a href="{{ route('cliente.create') }}" class="btn-novo">
            + Cadastrar Novo Cliente
        </a>
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Data Nascimento</th>
                <th>CEP</th>
                <th>Rua</th>
                <th>Número</th>
                <th>Bairro</th>
                <th>Cidade</th>
                <th>UF</th>
                <th>Data do Cadastro</th>
                <th>Última edição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nome }}</td>
                    <td>{{  date('d/m/Y', strtotime($cliente->dataNascimento)) }}</td>
                    <td>{{ $cliente->cep }}</td>
                    <td>{{ $cliente->rua }}</td>
                    <td>{{ $cliente->numCasa }}</td>
                    <td>{{ $cliente->bairro }}</td>
                    <td>{{ $cliente->cidade }}</td>
                    <td>{{ $cliente->uf }}</td>
                    <td>
                        {{ date('d/m/Y H:i', strtotime($cliente->created_at)) }}
                    </td>
                    <td>
                        {{ $cliente->updated_at->format('d/m/Y H:i:s') }}
                    </td>
                    <td>

                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn-edit">
                            Editar
                        </a>

                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Tem certeza que deseja excluir este cliente?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>