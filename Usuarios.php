<?php

require_once 'DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/usuarioController.php';



$usuarioController = new usuarioController(pdo: $pdo);

$usuarios = $usuarioController->listar();
