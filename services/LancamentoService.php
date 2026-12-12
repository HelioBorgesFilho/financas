<?php

namespace services;

use models\CategoriaLancamento;
use models\FormaPagamento;
use models\Lancamento;
use models\Usuarios;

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

                                if ($data['tipo'] == 'receita'){
                                    $data['forma_pagamento_id'] = null;
                                }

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

    public function categoria(int $idCategoria, array $listarCategorias){

        foreach($listarCategorias as $categoria){

            if($idCategoria == $categoria['id']){

                return $categoria['nome'];
            }
        }
    }

    public function pagamento(int $idpagamento, array $listarPagamento){

        foreach($listarPagamento as $pagamento){

            if($idpagamento == $pagamento['id']){

                return ['nome' => $pagamento['nome'], 'tipo' => $pagamento['tipo']];
            }
        }
    }

    public function lancamentosPeriodoService(int $de, int $ate) {

        $Lancamento = new Lancamento;

        $idUsuario = $_SESSION['usuario_id'];

        $listar = $Lancamento->listarPorPeriodo($de, $ate, $idUsuario);

        $quantidadeSaidas = 0;
        $quantidadeEntradas = 0;
        $saidasCentavos = 0;
        $entradasCentavos = 0;

        $arrayLancamentos = [];

        if(!empty($listar)){   

            $FormaPagamento = new FormaPagamento;
            $CategoriaLancamento = new CategoriaLancamento;
            $Usuarios = new Usuarios;
            
            $listarCategorias = $CategoriaLancamento->listar($idUsuario);
            $listFormaPagamento = $FormaPagamento->metodosPagamentos($idUsuario);

            foreach($listar as $lista){

                $listarUsuarioAtrubuido = $Usuarios->detalhes($lista['usuario_atrubuido_id']);
                $listarUsuarioLancador = $Usuarios->detalhes($lista['usuario_lancamento_id']);

                if($lista['tipo'] == 'despesa'){

                    $saidasCentavos = $saidasCentavos + $lista['valor_centavos'];
                    $quantidadeSaidas ++;

                    $arrayLancamentos[] = [
                        'id' => $lista['id'],
                        'tipo' => $lista['tipo'],
                        'valor_centavos' => $lista['valor_centavos'],
                        'descricao' => $lista['descricao'],
                        'local' => $lista['local'],
                        'data' => date('Y-m-d', $lista['data']),
                        'categoria' => ['id' => $lista['categoria_id'], 'nome' => $this->categoria($lista['categoria_id'], $listarCategorias)],
                        'forma_pagamento' => ['id' => $lista['forma_pagamento_id'], 'nome' => $this->pagamento($lista['forma_pagamento_id'], $listFormaPagamento)['nome'], 'tipo' => $this->pagamento($lista['forma_pagamento_id'], $listFormaPagamento)['tipo']],
                        'em_nome_de' => ['id' => $lista['usuario_atrubuido_id'], 'nome' => $listarUsuarioAtrubuido['nome']],
                        'lancado_por' => ['id' => $lista['usuario_lancamento_id'], 'nome' => $listarUsuarioLancador['nome']],
                        'criado_em' => date('Y-m-d', $lista['data']),
                        'repeticao' => $lista['repeticao'],
                        'comprovantes' => $lista['comprovantes_ids'],
                    ];
                }
                if($lista['tipo'] == 'receita'){

                    $entradasCentavos = $entradasCentavos + $lista['valor_centavos'];
                    $quantidadeEntradas ++;

                    $arrayLancamentos[] = [
                        'id' => $lista['id'],
                        'tipo' => $lista['tipo'],
                        'valor_centavos' => $lista['valor_centavos'],
                        'descricao' => $lista['descricao'],
                        'local' => $lista['local'],
                        'data' => date('Y-m-d', $lista['data']),
                        'categoria' => ['id' => $lista['categoria_id'], 'nome' => $this->categoria($lista['categoria_id'], $listarCategorias)],
                        'em_nome_de' => ['id' => $lista['usuario_atrubuido_id'], 'nome' => $listarUsuarioAtrubuido['nome']],
                        'lancado_por' => ['id' => $lista['usuario_lancamento_id'], 'nome' => $listarUsuarioLancador['nome']],
                        'criado_em' => date('Y-m-d', $lista['data']),
                        'repeticao' => $lista['repeticao'],
                        'comprovantes' => $lista['comprovantes_ids'],
                    ];                    
                }                
            }
        }

        $dePeriodo = new \DateTime(date('Y-m-d', $de));
        $atePeriodo = new \DateTime(date('Y-m-d', $ate));

        $periodo = $dePeriodo->diff($atePeriodo);

        return [
            'codigo' => empty($listar) ? 404 : 200,
            'mensagem' => [
                'periodo' => [
                    'de' => date('Y-m-d', $de),
                    'ate' => date('Y-m-d', $ate),
                    'periodo' => $periodo->days + 1
                ],
                'resumo' => [
                    'entradas_centavos' => $entradasCentavos,
                    'saidas_centavos' => $saidasCentavos,
                    'saldo_centavos' => $entradasCentavos - $saidasCentavos,
                    'quantidade_entradas' => $quantidadeEntradas,
                    'quantidade_saidas' => $quantidadeSaidas
                ],
                'itens' => $arrayLancamentos
            ]
        ];
    }
}