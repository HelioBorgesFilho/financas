<?php

namespace services;

use models\CategoriaLancamento;

class CategoriaService {

    public function lancarCategoria(array $data) : array {

        $CategoriaLancamento = new CategoriaLancamento;

        $idUsuario = $_SESSION['usuario_id'];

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

            return ['codigo' => 200, 'mensagem' => ['id' => $cadastrarCategoria, 'nome' => $data['nome'], 'tipo' => $data['tipo'], 'padrao' => false]];
        }

        return ['codigo' => 401, 'mensagem' => 'Já existe uma categoria de ' . $data['tipo'] .' com esse nome.', 'status' => 'categoria_duplicada'];
    }
}