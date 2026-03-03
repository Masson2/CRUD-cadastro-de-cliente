<!DOCTYPE html>
<html>

<head>
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/styleCadastro.css') }}">
</head>

<body>

    <div class="container">
        <div class="card">

            <h2>Editar Cliente</h2>

            <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" value="{{ $cliente->nome }}" required>
                </div>

                <div class="form-group">
                    <label>Data de Nascimento</label>
                    <input type="date" name="dataNascimento" value="{{ $cliente->dataNascimento }}" required>
                </div>

                <div class="form-group">
                    <label>CEP</label>
                    <input type="text" name="cep" value="{{ $cliente->cep }}" required>
                </div>

                <div class="form-group">
                    <label>Número da Casa</label>
                    <input type="number" name="numCasa" value="{{ $cliente->numCasa }}" required>
                </div>

                <div class="form-group">
                    <label>Rua</label>
                    <input type="text" name="rua" value="{{ $cliente->rua }}" required>
                </div>

                <div class="form-group">
                    <label>Bairro</label>
                    <input type="text" name="bairro" value="{{ $cliente->bairro }}" required>
                </div>

                <div class="form-group">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="{{ $cliente->cidade }}" required>
                </div>

                <div class="form-group">
                    <label>UF</label>
                    <input type="text" name="uf" value="{{ $cliente->uf }}" required>
                </div>

                <div class="botoes-header">
                    <button type="submit" class="btn">
                        Atualizar
                    </button>
                    <a href="{{ route('clientes.index') }}" class="btn-secundario">
                        Ver Clientes
                    </a>
                </div>

            </form>

        </div>
    </div>

</body>

</html>