<?php
class UsuarioModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function buscarTodos(): array {
        $stmt = $this->pdo->query('SELECT * FROM usuarios');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscarUsuario($id): array {
        $stmt = $this->pdo->query("SELECT * FROM usuarios WHERE id = $id");
        return $stmt->fetch  (PDO::FETCH_ASSOC);
    }






    public function cadastrar($nome,$email,$telefone){
$sql = "INSERT INTO usuarios (nome, email, telefone) VALUES (:nome, :email, :telefone)";
$stmt = $this->pdo->prepare($sql);
     $stmt->execute([
    ':nome' => $nome,
     ':email' => $email,
      ':telefone' => $telefone,
]);


    }


   public function editar($nome,$email,$telefone,$id){
$sql = "UPDATE usuarios SET nome=?, email=?, telefone=? WHERE id=?";
$stmt = $this->pdo->prepare($sql);
return $stmt->execute([$nome,$email,$telefone,$id]);


    }



    public function deletar($id){
$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = $this->pdo->prepare($sql);
return $stmt->execute([
   $id
]);  }


}



?>