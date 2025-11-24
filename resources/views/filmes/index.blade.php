<!DOCTYPE html>
<html>
<head>
    <title>Lista de Filmes</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .btn { background: blue; color: white; padding: 10px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
    <h1>Lista de Filmes</h1>
    
    <a href="{{ route('filmes.create') }}" class="btn"> Novo Filme</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($filmes->count() > 0)
        <table>
            <tr>
                <th>Título</th>
                <th>Gênero</th>
                <th>Ano</th>
                <th>Descrição</th>
            </tr>
            @foreach($filmes as $filme)
            <tr>
                <td>{{ $filme->titulo }}</td>
                <td>{{ $filme->genero }}</td>
                <td>{{ $filme->ano_lancamento }}</td>
                <td>{{ $filme->descricao ?: '-' }}</td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Nenhum filme cadastrado.</p>
    @endif
</body>
</html>