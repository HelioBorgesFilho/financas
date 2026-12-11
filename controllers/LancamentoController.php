<?php

namespace controllers;

use controllers\Resposta;
use controllers\Validacao;
use services\LancamentoService;
use models\Lancamento;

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

                    if (count($dataEscolhida) == 3 && strlen($dataEscolhida[0]) == 2 && strlen($dataEscolhida[1]) == 2 && strlen($dataEscolhida[2]) == 4) {

                        $LancamentoService = new LancamentoService;

                        $novoLancamento = $LancamentoService->novoLancamento($data);

                        if ($novoLancamento['codigo'] == 200) {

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

    public function getLancamentos(int $id)
    {

        $Lancamento = new Lancamento;
        $Resposta = new Resposta;

        $idUsuario = $_SESSION['usuario_id'];

        $detalhes = $Lancamento->detalhes($idUsuario);

        $lancamentosusuario = [];

        foreach ($detalhes['dados'] as $lancamentos) {

            if ($lancamentos['usuario_lancamento_id'] != $idUsuario) {

                return $Resposta->modeloRespostaErro(403,  ['erro' => 'Id não pertece ao usuario logado.'], 'validação');
            }
            if ($lancamentos['id'] == $id) {

                $lancamentosusuario = $lancamentos;
            }
        }
        if (!empty($lancamentosusuario)) {

            return $Resposta->resposta(200, $lancamentosusuario);
        }
        return $Resposta->modeloRespostaErro(403,  ['erro' => 'Esse lançamento não existe.'], 'nao_encontrado');
    }

    function validarData(?string $data): bool
    {
        if (!is_string($data)) {
            return false;
        }

        $dataFormatada = \DateTime::createFromFormat('Y-m-d', $data);

        return $dataFormatada !== false
            && $dataFormatada->format('Y-m-d') === $data;
    }

    public function lancamentosPeriodo()
    {

        $Resposta = new Resposta;

        $de = $_GET['de'] ?? null;
        $ate = $_GET['ate'] ?? null;

        if (!$this->validarData($de) || !$this->validarData($ate)) {
            return [
                'codigo' => 422,
                'mensagem' => [
                    'mensagem' => 'Informe datas válidas no formato Y-m-d.',
                ]
            ];
        }

        $de = strtotime($de . ' 00:00:00');
        $ate = strtotime($ate . ' 23:59:59');

        if ($de > $ate) {
            return [
                'codigo' => 422,
                'mensagem' => [
                    'mensagem' => 'Escolha um período válido.',
                    'campo' => ['ate' => 'O mês final precisa ser o mesmo do inicial ou depois dele.']
                ]
            ];
        }
        $LancamentoService = new LancamentoService;

        $lancamentos = $LancamentoService->lancamentosPeriodoService($de, $ate);

        return $Resposta->resposta($lancamentos['codigo'], $lancamentos['mensagem']);
    }
}
