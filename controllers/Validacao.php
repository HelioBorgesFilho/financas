<?php

namespace controllers;

class Validacao {

    public function camposObrigatorios(string $requisicao, array $dados): array{

        $campos = [
            'cadastro' => ['nome' => 'obrigatorio', 'email' => 'obrigatorio', 'senha' => 'obrigatorio'],
            'login' => ['nome' => 'obrigatorio', 'email' => 'obrigatorio', 'senha' => 'obrigatorio'],
            'cadastrarFormaPagamento' => ['nome' => 'obrigatorio', 'tipo' => 'obrigatorio'],
            'despesa' => ['tipo' => 'obrigatorio', 'descricao' => 'obrigatorio', 'local' => 'obrigatorio', 'valor_centavos' => 'obrigatorio', 'forma_pagamento_id' => 'obrigatorio', 'data' => 'obrigatorio', 'categoria' => 'obrigatorio', 'em_nome_de_id' => 'obrigatorio', 'lancado_por_id' => 'obrigatorio'],
            'receita' => ['tipo' => 'obrigatorio', 'descricao' => 'obrigatorio', 'valor_centavos' => 'obrigatorio', 'data' => 'obrigatorio', 'categoria' => 'obrigatorio', 'em_nome_de_id' => 'obrigatorio', 'lancado_por_id' => 'obrigatorio'],
            'categoria' => ['nome' => 'obrigatorio', 'tipo' => 'obrigatorio', 'grupo_familia' => 'obrigatorio'],
            'editarCategoria' => ['codigo' => 'obrigatorio', 'nome' => 'obrigatorio'],
        ];

        $campoSelecionado = [];

        foreach($campos[$requisicao] as $posicao => $campo){

            if(isset($dados[$posicao])){

                if(trim($dados[$posicao]) == null){

                    $campoSelecionado[$posicao] = '';
                }
            } else {

                if($campo == 'obrigatorio'){

                    $campoSelecionado[$posicao] = '';
                }
            }        
        }

        $validado = empty($campoSelecionado) ? true : false;

        return ['validado' => $validado, 'dados' => $campoSelecionado];
    }

    public function camposInt(string $requisicao, array $dados){

        $campos = [

            'despesa' => ['valor_centavos', 'forma_pagamento_id', 'categoria', 'em_nome_de_id', 'lancado_por_id'],

            'receita' => ['valor_centavos', 'categoria', 'em_nome_de_id', 'lancado_por_id'],

            'categoria' => ['grupo_familia'],

            'editarCategoria' => ['codigo'],
        ];

        $campoSelecionado = [];

        foreach($campos[$requisicao] as $campo){

            if(!is_int($dados[$campo])){

                $campoSelecionado[$campo] = '';
            }
        }

        $validado = empty($campoSelecionado) ? true : false;

        return ['validado' => $validado, 'dados' => $campoSelecionado];
    }
}