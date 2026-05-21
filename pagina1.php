<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cadastar</title>        
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <h2>Cadastro de Aluno</h2>
        <form method="POST" action="cadastrar.php">
            <label for="nome">Nome: </label>
            <input type="text" name="nome" required><br><br>
            <label for="curso">Curso: </label>
            <input type="text" name="curso" required><br><br>
            <label for="email">E-mail: </label>
            <input type="email" name="email" required><br><br>
            <label for="telefone">Telefone: </label>
            <input type="text" name="telefone" required><br><br>
            <button type="submit">Cadastrar</button>
        </form>
    </body>
</html>