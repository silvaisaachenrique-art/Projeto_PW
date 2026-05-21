<?php

    require('conexao.php');

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $nome = $_POST["nome"];
        $ra = $_POST["ra"];
        $curso = $_POST["curso"];
        $email = $_POST["email"];
        $telefone = $_POST["telefone"];

        $campos = [];
        $valores = [];
        $tipos = "";

        if(!empty($nome))
        {
            $campos[] = "NOME = ?";
            $valores[] = $nome;
            $tipos .= "s";
        }

        if(!empty($curso))
        {
            $campos[] = "CURSO = ?";
            $valores[] = $curso;
            $tipos .= "s";
        }

        if(!empty($email))
        {
            $campos[] = "EMAIL = ?";
            $valores[] = $email;
            $tipos .= "s";
        }

        if(!empty($telefone))
        {
            $campos[] = "TELEFONE = ?";
            $valores[] = $telefone;
            $tipos .= "s";
        }

        if(empty($campos))
        {
            die("Nennhum campo foi editado");
        }

        $sql = "UPDATE ALUNO SET ". implode(", ",$campos)." WHERE RA = ?";
        $valores[] = $ra;
        $tipos .= 's';
        $stm = $conexao->prepare($sql);
        $stm->bind_param($tipos, ...$valores);

        if($stm->execute())
        {
            echo "Informações do usuário editadas com sucesso!"."<br><br>";

            echo '<a href="menu.php">Voltar</a>';
        }
        else
        {
            echo "Erro ao editar informações do aluno: ".$stm->error;
        }

        $stm->close();

        $conexao->close();

    }
?>