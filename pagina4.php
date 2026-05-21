<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Excluir</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <h2>Excluir Cadastro do Aluno</h2>
        <form method="POST" action="excluir.php">
            <label for="ra">RA do aluno: </label>
            <input type="text" name="ra" inputmode="numeric" pattern="[0-9]*" required><br><br>
            <button type="submit">Excluir</button>
        </form>
    </body>
</html>