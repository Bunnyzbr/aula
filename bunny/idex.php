<html>
<head>
    <title> agenda de cotatos - T30</title>
</head>
<body>
<h1> agenda de contaos - T30 </h1>
<h2> cadastrar contatos </h2>
<form action="salvar.php" method="$_POST">
    Nome:  <input type="text" name="nome"></br> </br>
    endereço: <input type="text" name="endereco"></br> </br>
    telefone: <input type="text" name="fone"></br> </br>
    <input type="submit" value="cadastrar">
</form>
<?php
     include ('conexao.php');
     $sql = "SELECT * FROM contatos";
     $resultado = mysqli_query($conexao,$sql);
if (mysqli_num_rows($resultado)){
    while ($linha = mysqli_fetch_assoc($resultado)){
        echo $linha['nome'] . " |" . $linha['endereco'] . "|" . $linha['telefone'] . "<br>";
    }
}else{
    echo "<h3> nenhum contato registrato.</h3>";
}
?>

</body>
</html>