<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 2 - Tabuada</title>
</head>

<body>
    <form method="POST" action="">
        <label for="numero">Digite um numero:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit" id="impar_par" name="impar_par">Verificar</button>
    </form>

    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            if (isset($_POST['impar_par']))
            {
                $numero = filter_var($_POST['numero'], FILTER_VALIDATE_INT);
                
                for ($i = 0; $i <= 10; $i++)
                {
                    $tabuada = $numero * $i;
                    echo "$numero * $i = $tabuada <br>";
                }
            }
        }
    ?>
</body>

</html>
