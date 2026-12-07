<?php

namespace controllers;

class Resposta {

    public function resposta($codigo, $mensagem): array
    {
        return ['codigo' => $codigo, 'mensagem' => $mensagem];
    }

    public function mensagensPadraoErro(string $acao, $nomeMensagem): string{

        $mensagens = [

            'cadastroUsuario' => ['nome' => 'Informe um nome com pelo menos 2 letras.', 'email' => 'Informe o e-mail.', 'senha' => 'Use pelo menos 8 caracteres.', 'idade' => 'Informe sua idade.',],

            'editarFormaPagamento' => ['digito_cartao' => 'Deve conter exatamente 4 dígitos numéricos.'],

            'log' => ['email' => 'Informe o e-mail.', 'senha' => 'Use pelo menos 8 caracteres.'],

            'cadastrarFormaPagamento' => ['email' => 'Informe o e-mail.', 'tipo' => 'Escolha o tipo da forma de pagamento.'],

            'despesa' => ['tipo' => 'Escolha um tipo.', 'descricao' => 'Escolha uma descrição.', 'local' => 'Escolha uma descrição.', 'valor_centavos' => 'Campo é um numero inteiro.', 'forma_pagamento_id' => 'Campo é um numero inteiro.', 'data' => 'Escolha uma descrição.', 'categoria' => 'Campo é um numero inteiro.', 'em_nome_de_id' => 'Campo é um numero inteiro.', 'lancado_por_id' => 'Campo é um numero inteiro.'],

            'receita' => ['tipo' => 'Escolha uma descrição.', 'descricao' => 'Escolha uma descrição.', 'valor_centavos' => 'Campo é um numero inteiro.', 'data' => 'Escolha uma descrição.', 'categoria' => 'Campo é um numero inteiro.', 'em_nome_de_id' => 'Campo é um numero inteiro.', 'lancado_por_id' => 'Campo é um numero inteiro.'],

            'categoria' => ['nome' => 'Informe um nome com pelo menos 2 letras.', 'tipo' => 'Escolha o tipo despesa ou receita.', 'grupo_familia' => 'Campo é um numero inteiro.'],

            'editarCategoria' => ['nome' => 'Informe um nome com pelo menos 2 letras.', 'codigo' => 'Campo é um numero inteiro.'],
        ];

        $mensagem = '';

        foreach($mensagens[$acao] as $posicao => $msg){

            if(isset($mensagens[$acao][$posicao])){

                if($posicao == $nomeMensagem){

                    $mensagem = $msg;
                }
            }else{

                $mensagem = 'Campo não encontrado, informe ao desenvolvedor.';
            }
        }
        return $mensagem;
    }

    public function modeloRespostaErro(int $codigo, $mensagem, ?string $status = null, ?string $acao = null, $campos = null): array {

        $respostaErro = ['erro' => ['mensagem' => $mensagem]];

        if($status != null){

            $respostaErro = ['erro' => ['codigo' => $status,'mensagem' => $mensagem]];
        }       

        if($campos){

            foreach($campos as $posicao => $campo){  
                
                if(trim($campo) == null){

                    $respostaErro["erro"]['campos'][$posicao] = $this->mensagensPadraoErro($acao, $posicao);
                }                
            }
        }

        return ['codigo' => $codigo, 'mensagem' => $respostaErro];       
    }
}