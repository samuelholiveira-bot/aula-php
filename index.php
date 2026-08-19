<?php
  include "acoes.php";

  $usuarios = selecionarTabela("usuarios");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>lista de usuarios</h1>
    <hr>
    <ul>
        <?php if(mysqli_num_rows($usuarios)> 0): ?>
        <?php else: ?>
            <li>Nenhum usuario encontrado.</li>
        <?php endif ?>    
    </ul>
</body>
</html>