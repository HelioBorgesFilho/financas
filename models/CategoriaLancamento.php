<?php

namespace models;

use core\Database;

class CategoriaLancamento
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(int $id): array
    {

        $sql = 'SELECT *
        FROM categoria_lancamentos WHERE codigo IS NULL OR usuario_criador_id = :usuario_id AND deletado = :deletado ORDER BY (codigo IS NULL) ASC, codigo ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario_id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':deletado', 0, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function atualizarCodigo(int $id, int $codigo): array
    {

        $sql = 'UPDATE categoria_lancamentos SET codigo = :codigo WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':codigo', $codigo);

            $stmt->execute();

            return [
                'status' => true,
                'mensagem' => 'Alteração efetuada.'
            ];

    }

    public function cadastrarCategoria(int $idUsuario, array $data)
    {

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

    public function edicao(int $idUsuario, int $id, array $data): array
    {

        try {

            $sql = 'UPDATE categoria_lancamentos SET nome = :nome, usuario_editor_id = :usuario_editor_id, data_edicao = :data_edicao, codigo = :codigo WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':nome', $data['nome']);
            $stmt->bindValue(':codigo', $data['codigo']);
            $stmt->bindValue(':usuario_editor_id', $idUsuario);
            $stmt->bindValue(':data_edicao', time());

            $stmt->execute();

            return [
                'status' => true,
                'mensagem' => 'Alteração efetuada.'
            ];

        } catch (\PDOException $e) {
            return [
                'status' => false,
                'mensagem' => 'Erro interno.'
            ];
        }
    }

    public function marcarComoDeletada(int $id) {

        try {

            $sql = 'UPDATE categoria_lancamentos SET deletado = :deletado WHERE id = :id';

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':deletado', 1);
            $stmt->execute();

            return [
                'codigo' => 200,
                'mensagem' => ['mensagem' => 'Deletado.']
            ];
        } catch (\PDOException $e) {
            return [
                'codigo' => 500,
                'mensagem' => 'Erro interno.'
            ];
        }
    }

    public function excluirDefinitivamente(int $id) {

        try {

            $sql = 'DELETE FROM categoria_lancamentos WHERE id = :id';

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            return [
                'codigo' => 200,
                'mensagem' => 'Deletado.'
            ];
        } catch (\PDOException $e) {
            return [
                'codigo' => 500,
                'mensagem' => ['mensagem' => 'Erro interno.']
            ];
        }
    }
}