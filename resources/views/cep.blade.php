<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta CEP</title>

    <link rel="stylesheet" href="{{ asset('css/cep.css') }}">
</head>
<body>

    <div class="container">

        <h1>Consulta CEP</h1>

        <form action="/consultar-cep" method="get">

            <input
                type="text"
                name="cep"
                placeholder="Digite o CEP"
                value="{{ request('cep') }}"
                @if(isset($dados) || isset($erro)) readonly @endif
            >

            <button
                type="submit"
                @if(isset($dados) || isset($erro)) disabled @endif
            >
                Consultar
            </button>

        </form>

        @if ($errors->any())
            <div class="erro">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(isset($dados))

            <div class="resultado">

                <h2>Resultado</h2>

                <p><strong>CEP:</strong> {{$dados['cep']}}</p>
                <p><strong>Estado:</strong> {{$dados['estado']}}</p>
                <p><strong>DDD:</strong> {{$dados['ddd']}}</p>
                <p><strong>IBGE:</strong> {{$dados['ibge']}}</p>
                <p><strong>Logradouro:</strong> {{$dados['logradouro']}}</p>
                <p><strong>Bairro:</strong> {{$dados['bairro']}}</p>
                <p><strong>Cidade:</strong> {{$dados['localidade']}}</p>
                <p><strong>UF:</strong> {{$dados['uf']}}</p>

                <a href="/" class="btn-nova-consulta">
                    Nova Consulta
                </a>

            </div>

        @endif

        @if(isset($erro))

            <div class="erro">
                {{$erro}}
            </div>

            <a href="/" class="btn-nova-consulta">
                Tentar Novamente
            </a>

        @endif

    </div>

</body>
</html>