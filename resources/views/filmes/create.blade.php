<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Filme</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: blue; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .back { margin-left: 10px; color: blue; text-decoration: none; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .field-error { border: 1px solid red; }
    </style>
</head>
<body>
    <h1>Cadastrar Filme</h1>

    @if($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <strong>Erros encontrados:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('filmes.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Titulo:</label>
            <input type="text" name="titulo" value="{{ old('titulo') }}" class="@error('titulo') field-error @enderror" required>
            @error('titulo')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Genero:</label>
            <input type="text" name="genero" value="{{ old('genero') }}" class="@error('genero') field-error @enderror" required>
            @error('genero')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Ano de Lancamento:</label>
            <input type="number" name="ano_lancamento" value="{{ old('ano_lancamento') }}" min="1900" max="2025" class="@error('ano_lancamento') field-error @enderror" required>
            @error('ano_lancamento')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Descricao:</label>
            <textarea name="descricao" rows="4" class="@error('descricao') field-error @enderror">{{ old('descricao') }}</textarea>
            @error('descricao')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Salvar Filme</button>
        <a href="{{ route('filmes.index') }}" class="back">Voltar</a>
    </form>
</body>
</html>