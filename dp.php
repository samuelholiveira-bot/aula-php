<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "exemplo";

  $conexao = mysqli_connect($hostname,$username,$password,$database);
    
if(!$conexao){
    die("correu um erro na conexão com o banco!" .
    mysqli_connect_error());
}

?>  