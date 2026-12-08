<?php

namespace controllers;

use controllers\Resposta;
use controllers\Validacao;
use services\LancamentoService;

class LancamentoController
{

    public function verificarLancamento(array $data)
    {

        $Resposta = new Resposta;
        $Validacao = new Validacao;

        if (empty($data)) {
            return $Resposta->modeloRespostaErro(400,  ['erro' => 'JSON mal formado.'], 'validação');
        }

        if (isset($data['tipo']) && trim($data['tipo']) == 'despesa' || isset($data['tipo']) && trim($data['tipo']) == 'receita') {

            $acao = trim($data['tipo']);

            $campos = $Validacao->camposObrigatorios($acao, $data);

            if ($campos['validado']) {

                $camposInt = $Validacao->camposInt($acao, $data);

                if ($camposInt['validado']) {

                    $dataEscolhida = explode('-', $data['data']);

                    if (count($dataEscolhida) == 3 && strlen($dataEscolhida[0]) == 2 && strlen($dataEscolhida[1]) == 2 && strlen($dataEscolhida[2]) == 4 ) {

                        $LancamentoService = new LancamentoService;

                        $novoLancamento = $LancamentoService->novoLancamento($data);

                        if($novoLancamento['codigo'] == 200){

                            return $Resposta->resposta($novoLancamento['codigo'], ['mensagem' => 'sucesso']);
                        }

                        return $Resposta->modeloRespostaErro($novoLancamento['codigo'], $novoLancamento['mensagem'], $novoLancamento['status']);

                    }

                    return $Resposta->modeloRespostaErro(401, ['data' => 'Formatação incorreta, use 00-00-0000.']);
                }

                return $Resposta->modeloRespostaErro(401, 'Campos devem ser preenchidos da forma correta.', 'validação', $acao, $camposInt['dados']);
            }

            return $Resposta->modeloRespostaErro(401, 'Campos devem ser preenchidos', 'validação', $acao, $campos['dados']);
        } else {

            return $Resposta->modeloRespostaErro(400,  ['erro' => 'Tipo de lançamento não permitido, apenas receita ou despesa.'], 'validação');
        }
    }
}
