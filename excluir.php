<?php

    require('conexao.php');

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $ra = $_POST["ra"];
        
        $sql = "DELETE FROM ALUNO WHERE RA = ?";
        $stm = $conexao->prepare($sql);
        $stm->bind_param("s", $ra);

        if($stm->execute()) {
            echo "Aluno excluído!"."<br><br>";

            echo '<a href="menu.php">Voltar</a>';
        }
        else {
            echo "Erro ao excluir o aluno: ".$stm->error;
        }

        $stm->close();

        $conexao->close();

    }
?>