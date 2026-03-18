<?php
require_once 'C:/Turma2/xampp/htdocs/Eventos/app/model/inscricaoModel.php';

class InscricaoController {
    private $inscricaoModel;

    public function __construct($pdo) {
        $this->inscricaoModel = new InscricaoModel($pdo);
    }

    // Método que abre a página de cadastro com as listas preenchidas
    public function exibirFormulario() {
        // Busca as duas listas necessárias
        $eventos = $this->inscricaoModel->buscarEventos();
        $usuarios = $this->inscricaoModel->buscarUsuarios();

        // Carrega a página passando as variáveis $eventos e $usuarios
        include 'app/view/cadastrarInscricao.php';
    }

    // Lista inscrições já cadastradas
    public function listarInscricoes() {
        $inscricoes = $this->inscricaoModel->buscarInscricoes();
        include 'app/view/listarInscricoes.php';
    }

    // Método que recebe o POST do formulário e grava
    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_ev = $_POST['id_evento'];
            $id_us = $_POST['id_usuario'];

            if ($this->inscricaoModel->inscricaoExiste($id_ev, $id_us)) {
                header("Location: inscricao.php?acao=listar&erro=duplicado");
                exit;
            }

            $this->inscricaoModel->salvarInscricao($id_ev, $id_us);
            
            // Redireciona para a listagem de inscrições após salvar
            header("Location: inscricao.php?acao=listar&sucesso=inscrito");
            exit;
        }
    }
}