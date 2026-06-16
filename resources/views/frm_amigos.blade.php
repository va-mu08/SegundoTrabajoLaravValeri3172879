<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Números Amigos</title>
</head>
<body>
    <h1>FRM NÚMEROS AMIGOS</h1>

    <form action="{{ route('amigos.store') }}" method="POST">
        @csrf
        <label>
            Número 1:
            <br>
            <input type="number" name="num1" step="1" min="1">
        </label>
        <br>
        <label>
            Número 2:
            <br>
            <input type="number" name="num2" step="1" min="1">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>
