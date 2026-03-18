<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<body>
    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required> <br>  <br>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" required><br>


        <input type="submit" value="Cadastrar">

    </form>
</body>
</html>

<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/usuarioController.php';

$usuarioController = new usuarioController($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];


    $usuarioController->cadastrar($nome, $email, $telefone);
    header('Location: ../../index.php');
}
