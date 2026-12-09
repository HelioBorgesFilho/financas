<?php

namespace services;

use models\CategoriaLancamento;
use models\FormaPagamento;
use models\Lancamento;

class LancamentoService
{

    public function novoLancamento(array $data)
    {

        if ($_SESSION['usuario_id'] == $data['em_nome_de_id']) {

            if ($_SESSION['usuario_id'] == $data['lancado_por_id']) {

                $CategoriaLancamento = new CategoriaLancamento;

                $listar = $CategoriaLancamento->listar($_SESSION['usuario_id']);

                if (!empty($listar)) {

                    $FormaPagamento = new FormaPagamento;

                    $listFormaPagamento = $FormaPagamento->metodosPagamentos($_SESSION['usuario_id']);

                    $data['forma_pagamento_id'] = array_key_exists('forma_pagamento_id', $data) ? trim($data['forma_pagamento_id']) : null;

                    $formaCorreta = false;

                    foreach ($listFormaPagamento as $formas) {

                        if (($data['tipo'] == 'receita') || ($formas['id'] == $data['forma_pagamento_id'])) {

                            $formaCorreta = true;
                        }
                    }

                    if($formaCorreta){

                        foreach($listar as $lista){

                            if ($lista['id'] == $data['categoria'] && $lista['tipo'] == $data['tipo']) {

                                $Lancamento = new Lancamento;

                                $data['tipo'] = trim($data['tipo']);
                                $data['valor_centavos'] = trim($data['valor_centavos']);
                                $data['descricao'] = trim($data['descricao']);
                                $data['local'] = trim($data['local']);
                                $data['data'] = \DateTimeImmutable::createFromFormat('!d-m-Y', $data['data'])->format('Y-m-d');
                                $data['data'] = strtotime(trim($data['data']));
                                $data['categoria'] = trim($data['categoria']);
                                $data['em_nome_de_id'] = trim($data['em_nome_de_id']);
                                $data['lancado_por_id'] = trim($data['lancado_por_id']);
                                $data['em_nome_de_id'] = trim($data['em_nome_de_id']);
                                $data['repeticao'] = array_key_exists('repeticao', $data) ? trim($data['repeticao']) : null;
                                $data['comprovante_ids'] = array_key_exists('comprovante_ids', $data) ? $data['comprovante_ids'] : null;

                                $lancar = $Lancamento->salvar($data);

                                if ($lancar['status']) {

                                    return ['codigo' => 200, 'mensagem' => ['mensagem' => ['mensagem' => 'Lançamento registrado']]];
                                }
                            }
                        }
                        return ['codigo' => 403, 'mensagem' => 'Categoria não pertence ao usuario ou tipo diferente.', 'status' => 'erro_lancamento'];
                    }

                    return ['codigo' => 401, 'mensagem' => 'Forma de pagamento desconhecida.', 'status' => 'erro_lancamento'];
                }

                return ['codigo' => 401, 'mensagem' => 'Categoria não corespondente.'];
            } else {

                return ['codigo' => 401, 'mensagem' => 'Usuario diferente do logado.'];
            }
        }

        return ['codigo' => 401, 'mensagem' => 'Usuario diferente do logado.'];
    }
}