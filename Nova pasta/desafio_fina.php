<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>

    <form action="resultado.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" required><br><br>

        <label for="altura">Altura (em metros):</label>
        <input type="number" step="0.01" id="altura" name="altura" required><br><br>

        <label for="peso">Peso (em kg):</label>
        <input type="number" step="0.1" id="peso" name="peso" required><br><br>

        <input type="submit" value="Calcular IMC">
    </form>
</body>
</html>

