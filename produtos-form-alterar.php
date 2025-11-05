<?php

    require_once 'config.inc.php';

    $id_p = $_GET['id_p'];
    $sql = "SELECT * FROM produtos WHERE id_p = '$id_p'";
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){
        while($dados = mysqli_fetch_array($resultado)){
            $produto = $dados['produto'];
            $preco = $dados['preco'];
            $estoque = $dados['estoque'];
            $id_p = $dados['id_p'];

        }
?>

<h2>Cadastro de Produtos</h2>
<form action="?pg=produtos-alterar" method="post">
    <input type="hidden" name="id_p" value="<?=$id_p?>">

    <label>Nome:</label>
    <input type="text" name="produto" value="<?=$produto?>"><br>
    <label>Preço:</label>
    <input type="number" name="preco" value="<?=$preco?>"><br>
    <label>Estoque:</label>
    <input type="number" name="estoque" value="<?=$estoque?>"><br>
    <input type="submit" value="Cadastrar Produto">

</form>

<?php
    }else{
        echo "<h2>Nenhum produto encontrado!</h2>";
    }
?>