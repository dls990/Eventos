<?php
require_once "C:/Turma2/xampp/htdocs/Eventos/app/model/usuarioModel.php";

class UsuarioController {
    private $usuarioModel;

    public function __construct($pdo) {
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    public function listar() {
        $usuarios = $this->usuarioModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/Eventos/app/view/listar.php";      
        return $usuarios;
    }
     public function buscarUsuario($id) {
        $usuario = $this->usuarioModel->buscarUsuario($id);
        return $usuario;
    }
 
public function cadastrar($nome, $email, $telefone){
    return $this->usuarioModel->cadastrar($nome, $email, $telefone);
}
public function editar($nome, $email, $telefone, $id){
    return $this->usuarioModel->editar($nome, $email, $telefone, $id);
}


     public function DeletarUsuario($id){
 $usuario = $this-> usuarioModel->deletar($id);
return $usuario;

    }
}
?>