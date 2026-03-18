<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/usuarioController.php';

$UsuarioController = new UsuarioController($pdo);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuario = $UsuarioController->buscarUsuario($id);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
</head>
<body>
    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" value="<?=$usuario['nome']?>" required><br>

        <label for="email">Descrição:</label>
        <input type="text" name="email" value="<?=$usuario['email']?>" required><br>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" value="<?=$usuario['telefone']?>" required>


        
        <input type="submit" value="Atualizar">

    </form>
</body>
</html>
<?php
}else {
    header("Location: listar.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
  $email = $_POST['email'];
  $telefone = $_POST['telefone'];

    $UsuarioController->editar($id, $nome, $email, $telefone);
    header('Location: ../../index.php');
}
