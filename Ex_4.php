<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - calcular fatorial</title>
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
                
                $resultado = 1;
                for ($i = 1; $i <= $numero; $i++)
                {
                    $resultado *= $i;
                }

                echo "$resultado";
            }
        }
    ?>
</body>

</html>
