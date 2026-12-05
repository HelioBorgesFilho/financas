<?php

namespace models;

use core\Database;

class CategoriaLancamento {

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    
    public function listar(int $id) : array {

        $sql = 'SELECT *
        FROM categoria_lancamentos WHERE codigo IS NULL OR usuario_criador_id = :usuario_id ORDER BY (codigo IS NULL) ASC, codigo ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario_id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function cadastrarCategoria(int $idUsuario, array $data) {

        $sql = 'INSERT INTO categoria_lancamentos (nome, tipo, codigo, usuario_criador_id, data) VALUES (:nome, :tipo, :codigo, :usuario_criador_id, :data)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nome', $data['nome']);
        $stmt->bindValue(':tipo', $data['tipo']);
        $stmt->bindValue(':codigo', $data['codigo']);
        $stmt->bindValue(':usuario_criador_id', $idUsuario);
        $stmt->bindValue(':data', time());

        $stmt->execute();

        return $this->db->lastInsertId();
    }
}