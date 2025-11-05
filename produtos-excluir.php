<?php

    require_once "config.inc.php";
    $id_p = $_GET["id_p"];
    $sql = "DELETE FROM produtos WHERE id_p = '$id_p'";

    $resultado = mysqli_query($conexao, $sql);

    if($resultado){
        echo "<p>Registro excluido com sucesso</p>!";
        echo "<a href='?pg=produtos-admin'>Voltar</a>";
    }else{
        echo "Erro ao excluir registro!";
    }

    mysqli_close($conexao);