<?php
class EventosModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function buscarTodos(): array {
        $stmt = $this->pdo->query('SELECT * FROM eventos');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscarEventos($id): array {
        $stmt = $this->pdo->query("SELECT * FROM eventos WHERE id = $id");
        return $stmt->fetch  (PDO::FETCH_ASSOC);
    }






    public function cadastrarEventos($nome,$descricao,$data, $horario ,$local){
$sql = "INSERT INTO eventos (nome, descricao, data, horario, local) VALUES (:nome, :descricao, :data, :horario, :local)";
$stmt = $this->pdo->prepare($sql);
     $stmt->execute([
    ':nome' => $nome,
     ':descricao' => $descricao,
      ':data' => $data,
       ':horario' => $horario,
        ':local' => $local,
]);


    }


   public function editarEventos($nome,$descricao,$data, $horario ,$local,$id){
$sql = "UPDATE eventos SET nome=?, descricao=?, data=?, horario=?, local=? WHERE id=?";
$stmt = $this->pdo->prepare($sql);
return $stmt->execute([$nome,$descricao,$data,$horario,$local,$id]);


    }



    public function deletarEventos($id){
$sql = "DELETE FROM eventos WHERE id = ?";
$stmt = $this->pdo->prepare($sql);
return $stmt->execute([
   $id
]);  }


}



?>