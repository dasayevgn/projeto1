<?php

    require_once "config.inc.php";

    $sql = "SELECT * FROM produtos";

    $resultado = mysqli_query($conexao, $sql);

    echo "<a href='?pg=produtos-form'>Cadastrar Produtos</a>";

    echo "<h2>Lista de Produtos</h2><hr>";

    if (mysqli_num_rows($resultado) > 0) {
        while($dados = mysqli_fetch_array($resultado)) {
            echo "ID: " . $dados['id_p'] . "<br>";
            echo "Nome: " . $dados['produto'] . "<br>";
            echo "Preço: " . $dados['preco'] . "<br>";
            echo "Estoque: " . $dados['estoque'] . "<br>";
            echo "<a href='?pg=produtos-form-alterar&id_p=$dados[id_p]'>Editar</a>";
            echo " | <a href='?pg=produtos-excluir&id_p=$dados[id_p]'>Excluir</a>";
            echo "<hr>";
        }
    }else{
        echo "Nenhum produto cadastrado!";
    }