<?php

    require('conexao.php');

    $sql = "SELECT * FROM ALUNO";
    $resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Visualizar</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <h2>Lista de alunos</h2>

        <?php if($resultado->num_rows > 0): ?>
            <table border="1" cellspacing="0">
                <tr>
                    <td>RA</td>
                    <td>Nome</td>
                    <td>Curso</td>
                    <td>Email</td>
                    <td>Telefone</td>
                </tr>

                <?php while($linha = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $linha['RA'] ?></td>
                        <td><?php echo $linha['NOME'] ?></td>
                        <td><?php echo $linha['CURSO'] ?></td>
                        <td><?php echo $linha['EMAIL'] ?></td>
                        <td><?php echo $linha['TELEFONE'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

        <?php else: ?>
            <p><?php echo "Nenhum aluno encontrado." ?></p>
        <?php endif; ?>

        <?php $conexao->close(); ?>
        <br>
        <a href="menu.php">Voltar ao Menu</a>
    </body>
</html>