<?php
class InscricaoModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Busca todos os eventos para o SELECT do formulário
    public function buscarEventos() {
        $stmt = $this->pdo->query("SELECT id, nome FROM eventos ORDER BY nome ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Busca todos os usuários para o SELECT do formulário
    public function buscarUsuarios() {
        $stmt = $this->pdo->query("SELECT id, nome FROM usuarios ORDER BY nome ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Verifica se usuário já está inscrito no evento
    public function inscricaoExiste($id_evento, $id_usuario) {
        $sql = "SELECT COUNT(*) FROM inscricoes WHERE id_evento = :id_evento AND id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_evento' => $id_evento,
            ':id_usuario' => $id_usuario
        ]);
        return $stmt->fetchColumn() > 0;
    }

    // Salva a união entre o Evento e o Usuário
    public function salvarInscricao($id_evento, $id_usuario) {
        if ($this->inscricaoExiste($id_evento, $id_usuario)) {
            return false;
        }

        $sql = "INSERT INTO inscricoes (id_evento, id_usuario) VALUES (:id_evento, :id_usuario)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_evento' => $id_evento,
            ':id_usuario' => $id_usuario
        ]);
    }

    // Busca todas as inscrições com dados de evento e usuário
    public function buscarInscricoes() {
        $sql = "SELECT i.id, e.nome AS evento, u.nome AS usuario, e.data AS data_evento, e.local AS local_evento
                FROM inscricoes i
                JOIN eventos e ON i.id_evento = e.id
                JOIN usuarios u ON i.id_usuario = u.id
                ORDER BY e.data, e.nome, u.nome";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}