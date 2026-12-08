<?php

namespace controllers;

use controllers\Resposta;
use controllers\Validacao;
use services\CategoriaService;
use models\CategoriaLancamento;

class CategoriaController
{

    public function lancarCategoria(array $data) : array
    {

        $Resposta = new Resposta;
        $Validacao = new Validacao;

        if (empty($data)) {
            return $Resposta->modeloRespostaErro(400,  ['erro' => 'JSON mal formado.'], 'validação');
        }

        $campos = $Validacao->camposObrigatorios('categoria', $data);

        if ($campos['validado']) {

            if (isset($data['tipo']) && trim($data['tipo']) == 'despesa' || isset($data['tipo']) && trim($data['tipo']) == 'receita') {

                $camposInt = $Validacao->camposInt('categoria', $data);

                if ($camposInt['validado']) {

                    $CategoriaService = new CategoriaService;

                    $retorno = $CategoriaService->novaCategoria($data);

                    if ($retorno['codigo'] == 200) {

                        return $Resposta->resposta($retorno['codigo'], $retorno['mensagem']);
                    }
                    return $Resposta->modeloRespostaErro($retorno['codigo'], $retorno['mensagem'], $retorno['status']);
                }

                return $Resposta->modeloRespostaErro(422, 'Campos devem ser preenchidos', 'validação', 'categoria', $camposInt['dados']);
            }
    
            return $Resposta->modeloRespostaErro(422,  'Tipo de lançamento não permitido, apenas receita ou despesa.', 'validação');
        }  
        
        return $Resposta->modeloRespostaErro(422, 'Campos devem ser preenchidos', 'validação', 'categoria', $campos['dados']);
    }

    public function listaDespesa(){

        $CategoriaLancamento = new CategoriaLancamento;
        $Resposta = new Resposta;

        $idUsuario = $_SESSION['usuario_id'];

        $listaUsuario = $CategoriaLancamento->listar($idUsuario);

        $listaCategoria = [];

        foreach ($listaUsuario as $lista) {

            if (($lista['codigo'] === null || $lista['usuario_criador_id'] == $idUsuario) && $lista['deletado'] == 0 && $lista['tipo'] === 'despesa') {
                $listaCategoria[] = [
                    'id'           => $lista['id'],
                    'nome'         => $lista['nome'],
                    'padrao'       => $lista['codigo'] === null,
                    'codigo'       => $lista['codigo'] ?? 0,
                    'grupo_familia' => $lista['grupo_familia'] ?? 0,
                ];
            }
        }

        return $Resposta->resposta(200, $listaCategoria);
    }

    public function listaReceita(){

        $CategoriaLancamento = new CategoriaLancamento;
        $Resposta = new Resposta;

        $idUsuario = $_SESSION['usuario_id'];

        $listaUsuario = $CategoriaLancamento->listar($idUsuario);

        $listaCategoria = [];

        foreach ($listaUsuario as $lista) {
            
            if (($lista['codigo'] === null || $lista['usuario_criador_id'] == $idUsuario) && $lista['deletado'] == 0 && $lista['tipo'] === 'receita') {
                $listaCategoria[] = [
                    'id'           => $lista['id'],
                    'nome'         => $lista['nome'],
                    'padrao'       => $lista['codigo'] === null,
                    'codigo'       => $lista['codigo'] ?? 0,
                    'grupo_familia' => $lista['grupo_familia'] ?? 0,
                ];
            }
        }

        return $Resposta->resposta(200, $listaCategoria);
    }

    public function editarCategoria(int $idCategoria, array $data) : array {

        $Resposta = new Resposta;
        $Validacao = new Validacao;

        if (empty($data)) {
            return $Resposta->modeloRespostaErro(400,  ['mensagem' => 'JSON mal formado.'], 'validação');
        }

        $campos = $Validacao->camposObrigatorios('editarCategoria', $data);

        if ($campos['validado']) {

            $camposInt = $Validacao->camposInt('editarCategoria', $data);

            if ($camposInt['validado']) {

                $CategoriaService = new CategoriaService;

                $retorno = $CategoriaService->atualizarCategoria($idCategoria, $data);

                if ($retorno['codigo'] == 200) {

                    return $Resposta->resposta($retorno['codigo'], $retorno['mensagem']);
                }
                return $Resposta->modeloRespostaErro($retorno['codigo'], $retorno['mensagem'], $retorno['status']);
            }
            return $Resposta->modeloRespostaErro(422, 'Campos devem ser preenchidos', 'validação', 'editarCategoria', $camposInt['dados']);
        }
        return $Resposta->modeloRespostaErro(422, 'Campos devem ser preenchidos', 'validação', 'editarCategoria', $campos['dados']);
    }

    public function deletando(int $id){

        $Resposta = new Resposta;
        $CategoriaService = new CategoriaService;

        $idUsuario = $_SESSION['usuario_id'];

        $excluirCategoria = $CategoriaService->excluirCategoria($id, $idUsuario);

        if($excluirCategoria['codigo'] == 200){

            return $Resposta->resposta($excluirCategoria['codigo'], $excluirCategoria['mensagem']);
        }

        return $Resposta->modeloRespostaErro($excluirCategoria['codigo'], $excluirCategoria['mensagem'], $excluirCategoria['motivo']);        
    }
}