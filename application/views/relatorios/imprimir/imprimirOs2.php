<!DOCTYPE html>
<html>

<head>
    <title>MAPOS</title>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/fullcalendar.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/main.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/blue.css" class="skin-color" />
    <style>
        .page-break {
            page-break-before: always;
        }
        @media print {
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>

<body style="background-color: transparent">
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="span12">
                <div class="widget-box">
                    <?= $topo ?>
                    <div class="widget-title">
                        <h4 style="text-align: center; font-size: 1.1em; padding: 5px;">
                            <?= ucfirst($title) ?>
                        </h4>
                    </div>
                    <div class="widget-content nopadding tab-content">
                        <table width="100%" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="70" align="center" style="font-size: 12px">OS</th>
                                    <th width="200" align="center" style="font-size: 12px">CLIENTE</th>
                                    <th width="150" align="center" style="font-size: 12px">STATUS</th>
                                    <th width="100" align="center" style="font-size: 12px">DATA</th>
                                    <th width="400" align="center" style="font-size: 12px">DESCRIÇÃO</th>
                                    <th width="140" align="center" style="font-size: 12px">TOTAL PRODUTOS</th>
                                    <th width="140" align="center" style="font-size: 12px">TOTAL SERVIÇOS</th>
                                    <th width="140" align="center" style="font-size: 12px">TOTAL</th>
                                    <th width="140" align="center" style="font-size: 12px">DESCONTO</th>
                                    <th width="100" align="center" style="font-size: 12px">TOTAL COM DESCONTO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach ($os as $c) {
                                        echo '<tr>';
                                        echo '<td align="center"><small>' . $c->idOs . '</small></td>';
                                        echo '<td><small>' . $c->nomeCliente . '</small></td>';
                                        echo '<td align="center"><small>' . $c->status . '</small></td>';
                                        echo '<td align="center"><small>' . date('d/m/Y', strtotime($c->dataInicial)) . '</small></td>';
                                        echo '<td><small>' . $c->descricaoProduto . '</small></td>';
                                        echo '<td align="center"><small>R$: ' . number_format($c->total_produto, 2, ',', '.') . '</small></td>';
                                        echo '<td align="center"><small>R$: ' . number_format($c->total_servico, 2, ',', '.') . '</small></td>';
                                        echo '<td align="center"><small>R$: ' . number_format($c->total_produto + $c->total_servico, 2, ',', '.') . '</small></td>';
                                        echo '<td align="center"><small>' . ($c->tipo_desconto == "real" ? "R$ " : "") . $c->desconto ." ". ($c->tipo_desconto == "porcento" ? " %" : "") .'</small></td>';
                                        echo '<td align="center"><small>R$: ' . number_format($c->valor_desconto != 0 ? $c->valor_desconto : $c->total_produto + $c->total_servico, 2, ',', '.'). '</small></td>';
                                        echo '</tr>';
                                    }
    ?>

                                <tr style="background-color: gainsboro;">
                                    <td colspan="5"></td>
                                    <td align="center"><small>R$: <?= number_format($total_produtos, 2, ',', '.') ?></small></td>
                                    <td align="center"><small>R$: <?= number_format($total_servicos, 2, ',', '.') ?></small></td>
                                    <td align="center"><small>R$: <?= number_format($total_produtos + $total_servicos, 2, ',', '.') ?> </small></td>
                                    <td align="center"><small> </small></td>
                                    <td align="center"><small>R$: <?= number_format($total_geral, 2, ',', '.') ?></small></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h5 style="text-align: right; font-size: 0.8em; padding: 5px;">Data do Relatório: <?php echo date('d/m/Y'); ?></h5>
            </div>
        </div>
    </div>

    <!-- Quebra de página para o resumo -->
    <div class="page-break"></div>

    <!-- Seção de resumo em nova página -->
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="span12">
                <!-- Título da seção de resumo -->
                <div class="widget-box">
                    <div class="widget-title">
                        <h4 style="text-align: center; font-size: 1.1em; padding: 5px;">
                            Resumo do Relatório de OS
                        </h4>
                    </div>
                </div>

                <!-- Resumo de Peças Utilizadas -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-title">
                        <h4 style="text-align: center; font-size: 1.1em; padding: 5px;">
                            Resumo de Peças Utilizadas
                        </h4>
                    </div>
                    <div class="widget-content nopadding tab-content">
                        <table width="100%" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="50" align="center" style="font-size: 12px">ID</th>
                                    <th width="400" align="center" style="font-size: 12px">DESCRIÇÃO</th>
                                    <th width="100" align="center" style="font-size: 12px">UNIDADE</th>
                                    <th width="100" align="center" style="font-size: 12px">QUANTIDADE TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // Agrupa produtos por ID e soma as quantidades
                                    $produtos_agrupados = [];
                                    
                                    foreach ($os as $ordem) {
                                        if (isset($ordem->produtos) && is_array($ordem->produtos)) {
                                            foreach ($ordem->produtos as $produto) {
                                                $id = $produto->produtos_id;
                                                
                                                if (!isset($produtos_agrupados[$id])) {
                                                    $produtos_agrupados[$id] = [
                                                        'id' => $id,
                                                        'descricao' => $produto->descricao,
                                                        'unidade' => $produto->unidade,
                                                        'quantidade' => 0
                                                    ];
                                                }
                                                
                                                $produtos_agrupados[$id]['quantidade'] += $produto->quantidade;
                                            }
                                        }
                                    }
                                    
                                    // Exibe os produtos agrupados
                                    foreach ($produtos_agrupados as $produto) {
                                        echo '<tr>';
                                        echo '<td align="center"><small>' . $produto['id'] . '</small></td>';
                                        echo '<td><small>' . $produto['descricao'] . '</small></td>';
                                        echo '<td align="center"><small>' . $produto['unidade'] . '</small></td>';
                                        echo '<td align="center"><small>' . $produto['quantidade'] . '</small></td>';
                                        echo '</tr>';
                                    }
                                    
                                    if (empty($produtos_agrupados)) {
                                        echo '<tr><td colspan="4" align="center">Nenhuma peça utilizada</td></tr>';
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Resumo de Serviços Realizados -->
                <div class="widget-box" style="margin-top: 20px;">
                    <div class="widget-title">
                        <h4 style="text-align: center; font-size: 1.1em; padding: 5px;">
                            Resumo de Serviços Realizados
                        </h4>
                    </div>
                    <div class="widget-content nopadding tab-content">
                        <table width="100%" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="50" align="center" style="font-size: 12px">ID</th>
                                    <th width="500" align="center" style="font-size: 12px">DESCRIÇÃO</th>
                                    <th width="100" align="center" style="font-size: 12px">QUANTIDADE TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // Agrupa serviços por ID e soma as quantidades
                                    $servicos_agrupados = [];
                                    
                                    foreach ($os as $ordem) {
                                        if (isset($ordem->servicos) && is_array($ordem->servicos)) {
                                            foreach ($ordem->servicos as $servico) {
                                                $id = $servico->servicos_id;
                                                
                                                if (!isset($servicos_agrupados[$id])) {
                                                    $servicos_agrupados[$id] = [
                                                        'id' => $id,
                                                        'nome' => $servico->nome,
                                                        'quantidade' => 0
                                                    ];
                                                }
                                                
                                                $servicos_agrupados[$id]['quantidade'] += $servico->quantidade;
                                            }
                                        }
                                    }
                                    
                                    // Exibe os serviços agrupados
                                    foreach ($servicos_agrupados as $servico) {
                                        echo '<tr>';
                                        echo '<td align="center"><small>' . $servico['id'] . '</small></td>';
                                        echo '<td><small>' . $servico['nome'] . '</small></td>';
                                        echo '<td align="center"><small>' . $servico['quantidade'] . '</small></td>';
                                        echo '</tr>';
                                    }
                                    
                                    if (empty($servicos_agrupados)) {
                                        echo '<tr><td colspan="3" align="center">Nenhum serviço realizado</td></tr>';
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h5 style="text-align: right; font-size: 0.8em; padding: 5px;">Data do Relatório: <?php echo date('d/m/Y'); ?></h5>
            </div>
        </div>
    </div>
</body>

</html>
