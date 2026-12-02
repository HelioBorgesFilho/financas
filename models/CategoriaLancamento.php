<?php

namespace models;

use core\Database;

class CategoriaLancamento {

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    
    public function listar(int $id, int $categoriaId) : array {

        $sql = 'SELECT *
        FROM categoria_lancamentos
        WHERE usuario_criador_id = :usuario_id
          AND codigo = :categoria_id';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario_id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':categoria_id', $categoriaId, \PDO::PARAM_INT);
        $stmt->execute();

        $test = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $test;
    }
}