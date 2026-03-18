<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/usuarioController.php';

$UsuarioController = new usuarioController($pdo);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuario = $UsuarioController->DeletarUsuario($id);
    header('Location: ../../index.php');
}else {
    header('Location: ../../index.php');
}

?>