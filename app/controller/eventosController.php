<?php
require_once "C:/Turma2/xampp/htdocs/Eventos/app/model/eventoModel.php";

class EventosController {
    private $eventosModel;

    public function __construct($pdo) {
        $this->eventosModel = new EventosModel($pdo);
    }

    public function listarEventos() {
        $eventos = $this->eventosModel->buscarTodos();
        include_once "C:/Turma2/xampp/htdocs/Eventos/app/view/listarEventos.php";      
        return $eventos;
    }
     public function buscarEventos($id) {
        $eventos = $this->eventosModel->buscarEventos($id);
        return $eventos;
    }
 
public function cadastrarEventos($nome, $descricao, $data, $horario, $local){
    return $this->eventosModel->cadastrarEventos($nome, $descricao, $data, $horario, $local);
}
public function editarEventos($nome, $descricao, $data, $horario, $local, $id){
    return $this->eventosModel->editarEventos($nome, $descricao, $data, $horario, $local, $id);
}


     public function DeletarEventos($id){
 $eventos = $this-> eventosModel->deletarEventos($id);
return $eventos;

    }
}
?>