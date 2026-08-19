<?php

require_once "dp.php";
function selecionarTabela($tabela){
global $conexao;
$sql = "SELECT * FROM $tabela";
$resultado = mysqli_query($conexao,$sql);
return $resultado;





}



?>