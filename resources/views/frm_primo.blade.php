<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Número Primo</title>
</head>
<body>
    <h1>FRM NÚMERO PRIMO</h1>

    <form action="{{ route('primo.store') }}" method="POST">
        @csrf
        <label>
            Número:
            <br>
            <input type="number" name="numero" step="1" min="0">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>
