<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/eventosController.php';

$EventosController = new EventosController($pdo);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $evento = $EventosController->DeletarEventos($id);
    header('Location: ../../index.php');
}else {
    header('Location: ../../index.php');
}

?>