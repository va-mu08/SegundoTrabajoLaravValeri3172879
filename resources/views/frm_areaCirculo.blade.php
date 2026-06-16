<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área del Círculo</title>
</head>
<body>
    <h1>FRM ÁREA DEL CÍRCULO</h1>

    <form action="{{ route('area.circulo.store') }}" method="POST">
        @csrf
        <label>
            Radio:
            <br>
            <input type="number" name="radio" step="any">
        </label>
        <br><br>
        <button type="submit">areaCirculo</button>
    </form>
</body>
</html>
