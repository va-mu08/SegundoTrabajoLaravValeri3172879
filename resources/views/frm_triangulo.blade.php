<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área del Triángulo</title>
</head>
<body>
    <h1>FRM ÁREA DEL TRIÁNGULO</h1>

    <form action="{{ route('triangulo.store') }}" method="POST">
        @csrf
        <label>
            Base:
            <br>
            <input type="number" name="base" step="any">
        </label>
        <br>
        <label>
            Altura:
            <br>
            <input type="number" name="altura" step="any">
        </label>
        <br><br>
        <button type="submit">triangulo</button>
    </form>
</body>
</html>
