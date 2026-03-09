<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "bunny";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if(!$conexao){
    die ("erro de conexão. ".mysqli_connect_error());
}

?>