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

                $CategoriaService = new CategoriaService;
                
                $retorno = $CategoriaService->lancarCategoria($data);

                if($retorno['codigo'] == 200){

                    return $Resposta->resposta($retorno['codigo'], $retorno['mensagem']);
                }
                return $Resposta->modeloRespostaErro($retorno['codigo'], $retorno['mensagem'], $retorno['status']);
            }
    
            return $Resposta->modeloRespostaErro(400,  ['erro' => 'Tipo de lançamento não permitido, apenas receita ou despesa.'], 'validação');
        }  
        
        return $Resposta->modeloRespostaErro(401, 'Campos devem ser preenchidos', 'validação', 'categoria', $campos['dados']);
    }

    public function listaUsuario(){

        $CategoriaLancamento = new CategoriaLancamento;
        $Resposta = new Resposta;

        $idUsuario = $_SESSION['usuario_id'];

        $listaUsuario = $CategoriaLancamento->listar($idUsuario);

        $listaCategoria = [];

        foreach($listaUsuario as $lista){

            if($lista['codigo'] == null || $lista['usuario_criador_id'] == $idUsuario){

                $padrao = false;

                if($lista['codigo'] == null){

                    $padrao = true;
                }

                if($lista['tipo'] == 'receita'){

                    $listaCategoria['receita'][] = ['id' => $lista['id'], 'nome' => $lista['nome'], 'padrao' => $padrao];
                }
                if($lista['tipo'] == 'despesa'){

                    $listaCategoria['despesa'][] = ['id' => $lista['id'], 'nome' => $lista['nome'], 'padrao' => $padrao];
                }                               
            }            
        }

        return $Resposta->resposta(200, $listaCategoria);
    }
}
