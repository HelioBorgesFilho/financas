<?php

namespace models;

use core\Database;


class Lancamento
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function carregar(int $id)
    {
        try {
            $sql = 'SELECT * FROM lancamentos WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            $dados = $stmt->fetch(\PDO::FETCH_ASSOC);

            return [
                'status' => true,
                'mensagem' => $dados ?: []
            ];
        } catch (\PDOException $e) {
            return [
                'status' => false,
                'mensagem' => $e->errorInfo
            ];
        }
    }

    public function salvar($data)
    {
        try {
            $sql = 'INSERT INTO lancamentos (tipo, descricao, valor_centavos, local, forma_pagamento_id, data, data_edicao, categoria_id, usuario_lancamento_id, usuario_atrubuido_id, repeticao, comprovante_ids) VALUES (:tipo, :descricao, :valor_centavos, :local, :forma_pagamento_id, :data, :data_edicao, :categoria_id, :usuario_lancamento_id, :usuario_atrubuido_id, :repeticao, :comprovante_ids)';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':tipo' => $data['tipo'],
                ':descricao' => $data['descricao'],
                ':valor_centavos' => $data['valor_centavos'],
                ':local' => $data['local'],
                ':forma_pagamento_id' => $data['forma_pagamento_id'],
                ':data' => $data['data'],
                ':data_edicao' => $data['data'],
                ':categoria_id' => $data['categoria'],
                ':usuario_lancamento_id' => $data['em_nome_de_id'],
                ':usuario_atrubuido_id' => $data['lancado_por_id'],
                ':repeticao' => $data['repeticao'],
                ':comprovante_ids' => $data['comprovante_ids']
            ]);

            return [
                'status' => true,
                'id' => $this->db->lastInsertId()
            ];
        } catch (\PDOException $e) {
            return [
                'status' => false,
                'mensagem' => $e->errorInfo
            ];
        }
    }

    public function excluir(int $id)
    {
        try {
            $sql = "DELETE FROM lancamentos WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $status = $stmt->execute();

            return [
                'status' => true
            ];
        } catch (\PDOException $e) {
            return [
                'status' => false,
                'mensagem' => $e->errorInfo
            ];
        }
    }

    public function listar()
    {
        try {
            $sql = "SELECT * FROM lancamentos ORDER BY id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $dados = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return [
                'status' => true,
                'mensagem' => $dados
            ];
        } catch (\PDOException $e) {
            return [
                'status' => false,
                'mensagem' => $e->errorInfo
            ];
        }
    }

    public function detalhes(int $idUsuario)
    {

        $sql = 'SELECT * FROM lancamentos WHERE usuario_lancamento_id = :usuario_lancamento_id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario_lancamento_id', $idUsuario, \PDO::PARAM_INT);
        $stmt->execute();
        $dados = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return [
            'status' => true,
            'dados' => $dados
        ];
    }

    public function listarPorPeriodo(int $de, int $ate, int $idUsuario) {
        
        $sql = 'SELECT * FROM lancamentos WHERE usuario_lancamento_id = :idUsuario AND data BETWEEN :de AND :ate';

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':de', $de, \PDO::PARAM_INT);
        $stmt->bindValue(':ate', $ate, \PDO::PARAM_INT);
        $stmt->bindValue(':idUsuario', $idUsuario, \PDO::PARAM_INT);

        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    } 
}