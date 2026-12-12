<?php

namespace controllers;

use controllers\Resposta;
use controllers\Validacao;
use services\LancamentoService;
use models\Lancamento;
use models\FormaPagamento;
use models\Usuarios;
use models\CategoriaLancamento;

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

            $CategoriaLancamento = new CategoriaLancamento;
            $Usuarios = new Usuarios;
            
            $listarCategorias = $CategoriaLancamento->listar($idUsuario);

            foreach($listarCategorias as $list){

                if($list['id'] == $lancamentosusuario['categoria_id']){
                    $lancamentosusuario['categoria_id'] = ['id' => $list['id'], 'nome' => $list['nome']];
                }
            }

            if($lancamentosusuario['tipo'] != 'receita'){

                $FormaPagamento = new FormaPagamento;

                $listFormaPagamento = $FormaPagamento->metodosPagamentos($idUsuario);

                foreach($listFormaPagamento as $lista){

                    if($lista['id'] == $lancamentosusuario['forma_pagamento_id']){
                        $lancamentosusuario['forma_pagamento_id'] = ['id' => $lista['id'], 'nome' => $lista['nome'],  'tipo' => $lista['tipo']];
                    }
                }
            }
            
            $listarUsuarioAtrubuido = $Usuarios->detalhes($lancamentosusuario['usuario_atrubuido_id']);
            $listarUsuarioLancador = $Usuarios->detalhes($lancamentosusuario['usuario_lancamento_id']);

            $lancamentosusuario['em_nome_de'] = $listarUsuarioAtrubuido['nome'];
            $lancamentosusuario['lancado_por'] = $listarUsuarioLancador['nome'];

            if($lancamentosusuario['tipo'] != 'receita'){

                $arrayLancamentos = [
                    'id' => $lancamentosusuario['id'],
                    'tipo' => $lancamentosusuario['tipo'],
                    'valor_centavos' => $lancamentosusuario['valor_centavos'],
                    'descricao' => $lancamentosusuario['descricao'],
                    'local' => $lancamentosusuario['local'],
                    'data' => date('Y-m-d', $lancamentosusuario['data']),
                    'categoria' => $lancamentosusuario['categoria_id'],
                    'forma_pagamento' => $lancamentosusuario['forma_pagamento_id'],
                    'em_nome_de' => ['id' => $lancamentosusuario['usuario_atrubuido_id'], 'nome' => $listarUsuarioAtrubuido['nome']],
                    'lancado_por' => ['id' => $lancamentosusuario['usuario_lancamento_id'], 'nome' => $listarUsuarioLancador['nome']],
                    'criado_em' => date('Y-m-d', $lancamentosusuario['data']),
                    'repeticao' => $lancamentosusuario['repeticao'],
                    'comprovantes' => $lancamentosusuario['comprovantes_ids'],
                ];
            } else {

                $arrayLancamentos = [
                    'id' => $lancamentosusuario['id'],
                    'tipo' => $lancamentosusuario['tipo'],
                    'valor_centavos' => $lancamentosusuario['valor_centavos'],
                    'descricao' => $lancamentosusuario['descricao'],
                    'local' => $lancamentosusuario['local'],
                    'data' => date('Y-m-d', $lancamentosusuario['data']),
                    'categoria' => $lancamentosusuario['categoria_id'],
                    'em_nome_de' => ['id' => $lancamentosusuario['usuario_atrubuido_id'], 'nome' => $listarUsuarioAtrubuido['nome']],
                    'lancado_por' => ['id' => $lancamentosusuario['usuario_lancamento_id'], 'nome' => $listarUsuarioLancador['nome']],
                    'criado_em' => date('Y-m-d', $lancamentosusuario['data']),
                    'repeticao' => $lancamentosusuario['repeticao'],
                    'comprovantes' => $lancamentosusuario['comprovantes_ids'],
                ];
            }            

            return $Resposta->resposta(200, $arrayLancamentos);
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
