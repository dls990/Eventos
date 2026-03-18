<?php

require_once 'C:/Turma2/xampp/htdocs/Eventos/DB/Db.php';
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/controller/inscricaoController.php';

$inscricaoController = new InscricaoController(pdo: $pdo);

$acao = $_GET['acao'] ?? 'listar';

if ($acao === 'novo') {
    $inscricaoController->exibirFormulario();
    exit;
}

if ($acao === 'salvar') {
    $inscricaoController->salvar();
    exit;
}

if ($acao === 'listar') {
    $inscricaoController->listarInscricoes();
    exit;
}

header('Location: index.php');
exit;

