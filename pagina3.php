<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <h2>Editar dados do aluno</h2>
        <form method="POST" action="editar.php">
            <label for="nome">Nome: </label>
            <input type="text" name="nome"><br><br>
            <label for="ra">RA: </label>
            <input type="text" name="ra" inputmode="numeric" pattern="[0-9]*" required><br><br>
            <label for="curso">Curso: </label>
            <input type="text" name="curso"><br><br>
            <label for="email">E-mail: </label>
            <input type="email" name="email"><br><br>
            <label for="telefone">Telefone: </label>
            <input type="text" name="telefone"><br><br>
            <button type="submit">Atualizar</button>
        </form>
    </body>
</html>