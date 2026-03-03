<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>

    <link rel="stylesheet" href="{{ asset('css/styleCadastro.css') }}">
</head>

<body>

    <div class="container">
        <div class="card">

            <h2>Cadastro de Cliente</h2>

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" value="{{ old('nome') }}" required>
                    @error('nome')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Data de Nascimento</label>
                    <input type="date" name="dataNascimento" max="{{ date('Y-m-d') }}"
                        value="{{ old('dataNascimento') }}" required>
                    @error('dataNascimento')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>CEP</label>
                    <input type="text" name="cep" maxlength="9" oninput="formatarCEP(this)" value="{{ old('cep') }}"
                        id="cep" onblur="buscarCEP(this.value);" required>
                    @error('cep')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Número da Casa</label>
                    <input type="number" name="numCasa" min="1" value="{{ old('numCasa') }}" required>
                    @error('numCasa')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Rua</label>
                    <input type="text" name="rua" value="{{ old('rua') }}" id="rua" required>
                    @error('rua')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bairro</label>
                    <input name="bairro" type="text" id="bairro" size="40" required>
                    @error('bairro')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="{{ old('cidade') }}" id="cidade" required>
                    @error('cidade')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Estado</label>
                    <input name="uf" type="text" id="uf" size="2" required>

                    @error('uf')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="botoes-header">
                    <button type="submit" class="btn">
                        Cadastrar
                    </button>

                    <a href="{{ route('clientes.index') }}" class="btn-secundario">
                        Ver Clientes
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script src="{{ asset('js/cep.js') }}"></script>

</body>

</html>