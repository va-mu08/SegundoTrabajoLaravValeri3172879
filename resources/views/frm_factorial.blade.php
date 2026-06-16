<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial</title>
</head>
<body>
    <h1>FRM FACTORIAL</h1>

    <form action="{{ route('factorial.store') }}" method="POST">
        @csrf
        <label>
            Número:
            <br>
            <input type="number" name="numero" step="1" min="0">
        </label>
        <br><br>
        <button type="submit">factorial</button>
    </form>
</body>
</html>
