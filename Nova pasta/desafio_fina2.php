<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do IMC</title>
</head>
<body>
    <h1>Resultado do IMC</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome   = htmlspecialchars($_POST['nome']);
        $idade  = (int) $_POST['idade'];
        $altura = (float) $_POST['altura'];
        $peso   = (float) $_POST['peso'];

        if ($altura > 0) {
            $imc = $peso / ($altura * $altura);

            echo "<p>$nome, você tem $idade anos e seu IMC é: " . number_format($imc, 2, ',', '.') . "</p>";

            if ($imc < 18.5) {
                echo "<p>Classificação: Abaixo do peso</p>";
            } elseif ($imc < 25) {
                echo "<p>Classificação: Peso normal</p>";
            } elseif ($imc < 30) {
                echo "<p>Classificação: Sobrepeso</p>";
            } else {
                echo "<p>Classificação: Obesidade</p>";
            }
        } else {
            echo "<p>Erro: altura inválida.</p>";
        }
    } else {
        echo "<p>Preencha o formulário primeiro.</p>";
    }
    ?>

    <br>
    <a href="index.html">Voltar</a>
</body>
</html>


