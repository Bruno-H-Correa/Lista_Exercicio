<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1 - Par ou Ímpar</title>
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
                if ($numero === false)
                {
                    echo 'Número inválido!';
                }
                else 
                {
                    if ($numero % 2 == 0)
                    {
                        echo "O número $numero é <strong>par</strong>";
                    }
                    else 
                    {
                        echo "O número $numero é <strong>ímpar</strong>";
                    }
                }
            }
        }
    ?>
</body>

</html>
