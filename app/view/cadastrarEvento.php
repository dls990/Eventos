<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Evento</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div class="form-page">
        <div class="card-form">
            <h2>Cadastrar Evento</h2>
            <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required><br>

        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" required><br>

        <label for="data">Data:</label>
        <input type="date" name="data" required><br>

        <label for="horario">Horário:</label>
        <input type="time" name="horario" required><br>

        <label for="local">Local:</label>
        <input type="text" name="local" required>

        <button type="submit" class="btn-submit">Cadastrar</button>

    </form>
    </div>
    </div>
</body>
</html>

<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/eventosController.php';

$eventosController = new EventosController($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $local = $_POST['local'];


    $eventosController->cadastrarEventos($nome, $descricao, $data, $horario, $local);
    header('Location: ../../index.php');
}
