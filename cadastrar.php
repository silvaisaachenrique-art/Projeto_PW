<?php

    require('conexao.php');

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $nome = $_POST["nome"];
        $curso = $_POST["curso"];
        $email = $_POST["email"];
        $telefone = $_POST["telefone"];

        $sql = "INSERT INTO ALUNO (NOME, CURSO, EMAIL, TELEFONE) VALUES (?, ?, ?, ?)";
        $stm = $conexao->prepare($sql);
        $stm->bind_param("ssss", $nome,  $curso, $email, $telefone);

        if($stm->execute()) {
            echo "Aluno cadastrado com sucesso!"."<br><br>";

            echo '<a href="menu.php">Voltar</a>';
        }
        else {
            echo "Erro ao cadastrar aluno: ".$stm->error;
        }

        $stm->close();

        $conexao->close();

    }
?>