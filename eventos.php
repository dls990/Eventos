<?php
require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/eventosController.php';





$eventosController = new eventosController(pdo: $pdo);

$eventos = $eventosController->listarEventos();