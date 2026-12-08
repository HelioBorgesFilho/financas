<?php

namespace services;

use models\CategoriaLancamento;
use models\Usuarios;
use models\Lancamento;

class CategoriaService {

    public function novaCategoria(array $data) : array {

        $Usuarios = new Usuarios;

        $idUsuario = $_SESSION['usuario_id'];

        if($data['grupo_familia'] != 0){

            $grupoUsuario = $Usuarios->detalhes($idUsuario);

            if($grupoUsuario['id_familia'] != $data['grupo_familia']){

                return ['codigo' => 403, 'mensagem' => 'Usuario não pertence ao grupo familia informado.', 'status' => 'grupo_incorreto']; 
            }
        }

        $CategoriaLancamento = new CategoriaLancamento;       

        $listar = $CategoriaLancamento->listar($idUsuario);

        $listaCategoria = [];

        foreach($listar as $posicao => $lista){

            if($lista['usuario_criador_id'] == null){

                $listaCategoria[$posicao] = $lista;
            }
            if($lista['usuario_criador_id'] == $idUsuario){

                $listaCategoria[$posicao] = $lista;
            }
            if(ctype_digit($lista['codigo'])){

                $data['codigo'] = $lista['codigo'] + 1;
            }
        }

        $data['nome'] = trim($data['nome']);
        $data['tipo'] = trim($data['tipo']);

        $categoriaExite = false;

        foreach($listaCategoria as $lista){

            if($lista['nome'] == $data['nome'] && $lista['tipo'] == $data['tipo']){

                $categoriaExite = true;
            }
        }

        if($categoriaExite == false){    
            
            if(!isset($data['codigo'])){

                $data['codigo'] = 1;
            }

            $cadastrarCategoria = $CategoriaLancamento->cadastrarCategoria($idUsuario, $data);

            return ['codigo' => 200, 'mensagem' => ['mensagem' => ['id' => $cadastrarCategoria, 'codigo' => $data['codigo'], 'nome' => $data['nome'], 'tipo' => $data['tipo'], 'padrao' => false]]];
        }

        return ['codigo' => 409, 'mensagem' => 'Já existe uma categoria de ' . $data['tipo'] .' com esse nome.', 'status' => 'categoria_duplicada'];
    }

    public function atualizarCategoria(int $idCategoria, array $data) {

        $idUsuario = $_SESSION['usuario_id'];

        $CategoriaLancamento = new CategoriaLancamento;       

        $listar = $CategoriaLancamento->listar($idUsuario);

        foreach($listar as $lista){

            if($data['nome'] == $lista['nome'] && $lista['id'] != $idCategoria){

                return ['codigo' => 409, 'mensagem' => 'Nome de categoria já existe.', 'status' => 'categoria_duplicada'];
            }
            if($lista['id'] == $idCategoria && $lista['codigo'] === null){

                return ['codigo' => 403, 'mensagem' => 'As categorias padrão não podem ser alteradas.', 'status' => 'sem_permissao'];
            }
        }

        $data['codigo'] = trim($data['codigo']);
        $data['nome'] = trim($data['nome']);

        foreach($listar as $lista){

            if($lista['id'] == $idCategoria){

                $editado = $CategoriaLancamento->edicao($idUsuario, $lista['id'] ,$data);

                if($editado['status']){

                    if($lista['codigo'] != $data['codigo']){

                        $this->atualizarCodigo($idUsuario, $idCategoria, $data, $listar);
                    }

                    return ['codigo' => 200, 'mensagem' => ['mensagem' => ['id' => $lista['id'], 'codigo' => $data['codigo'], 'nome' => $data['nome'], 'tipo' => $lista['tipo'], 'padrao' => false]]];
                }

                return ['codigo' => 500, 'mensagem' => $editado['mensagem']];
            }
        }

        return ['codigo' => 404, 'mensagem' => 'Categoria não encontrada.', 'status' => 'nao_encontrado'];
    }

    public function atualizarCodigo(int $idUsuario, int $idCategoria, array $data, array $listar) : void {

        $CategoriaLancamento = new CategoriaLancamento;   
        
        foreach($listar as $lista){

            if($idCategoria != $lista['id'] && $lista['codigo'] <= $data['codigo'] && $lista["codigo"] != null){
                $data['codigo'] = $data['codigo'] + 1;

                $CategoriaLancamento->atualizarCodigo($lista['id'], $data['codigo']);
            }
        }
    }

    public function excluirCategoria(int $id, int $idUsuario){

        $CategoriaLancamento = new CategoriaLancamento;       

        $listar = $CategoriaLancamento->listar($idUsuario);

        $categoriaExite = false;

        foreach($listar as $lista){

            if($lista['codigo'] === null && $lista['id'] == $id){

                return ['codigo' => 403, 'mensagem' => 'As categorias padrão não podem ser apagadas.', 'motivo' => 'erro_lancamento'];
            }
            if($lista['codigo'] !== null && $lista['id'] == $id){

                $categoriaExite = true;
            }
        }

        if ($categoriaExite) {

            $Lancamento = new Lancamento;

            $lancamentos = $Lancamento->detalhes($idUsuario);

            if (!empty($lancamentos['dados'])) {

                foreach($lancamentos['dados'] as $lista){

                    if($lista['usuario_lancamento_id'] == $idUsuario && $lista['categoria_id'] == $id){

                        return $CategoriaLancamento->marcarComoDeletada($id);
                    }
                }
            }
            return $CategoriaLancamento->excluirDefinitivamente($id);
        }
        
        return ['codigo' => 422, 'mensagem' =>  ['mensagem' => 'Categoria não encontrada.', 'motivo' => 'erro_lancamento']];       
    }
}