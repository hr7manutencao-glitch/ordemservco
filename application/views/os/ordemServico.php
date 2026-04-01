<?php
    $totalServico = 0;
    $totalProdutos = 0;
    $totalParciais = 0;
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $configuration['app_name'] ?: 'Map-OS' ?> - OS #<?=str_pad($result->idOs, 4, '0', STR_PAD_LEFT)?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="icon" type="image/x-icon" href="<?=base_url()?>assets/img/favicon.png">
    <link href="<?=base_url()?>assets/css/custom.css" rel="stylesheet">
    <link href="<?=base_url()?>assets/font-awesome/css/font-awesome.css?>" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/os_externa.css">
<style>
.bd-navbar {
    padding:.75rem 0;
    background-color:#333649;
}
.bd-navbar .navbar-toggler {
    padding:0;
    border:0;
}
.bd-navbar .navbar-nav .nav-link {
    padding-right:.25rem;
    padding-left:.25rem;
    color:rgba(255,255,255,0.85);
}
.bd-navbar .navbar-nav .nav-link:hover,
.bd-navbar .navbar-nav .nav-link:focus {
    color:#fff;
}
.bd-navbar .navbar-nav .nav-link.active {
    font-weight:600;
    color:#fff
}
.container-md {
    background-color: #e6e6e6;
    text-align: center;
}
.deifeitoLaudo {
    background-color: #f8f9fb;
    padding: 10px;
    border: 1px solid #e4e4e4;
}
#assCliente-pad {
    border: 1px solid #333333;
    border-radius: 6px;
    background: #FFF;
}
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bd-navbar">
        <div class="container">
            <span>
                <img src="<?=base_url()?>assets/img/logo-two.png" style="height: 38px; margin-right: 10px;">
                <img src="<?=base_url()?>assets/img/logo-mapos-branco.png" style="height: 28px; margin-right: 10px;">
            </span>
            <span>
                <?php if (filter_var($_ENV['PAYMENT_GATEWAYS_INFINITYPAY_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN) && $result->status == 'Aprovado') :
                    $orderNsu = str_pad($result->idOs, 4, '0', STR_PAD_LEFT);
                    $produtoCheckout = "Ordem+de+serviço+nº+" . $orderNsu;
                    $precoCheckout = $result->valor_desconto ?: $result->valorTotal;
                    $precoFinalCheckout = (int) round(($precoCheckout - $result->totalParcial) * 100, 0);
                    $itemsArray = [[
                        'name'     => $produtoCheckout,
                        'price'    => 'precoFinalCheckout',
                        'quantity' => 1,
                    ]];
                    $itemsJson = json_encode($itemsArray, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    $url = "https://checkout.infinitepay.io/{$_ENV['PAYMENT_GATEWAYS_INFINITYPAY_USER']}?items=" . $itemsJson . "&redirect_url=" . $_ENV['PAYMENT_GATEWAYS_INFINITYPAY_REDIRECT_URL'];
                ?>
                    <a target="_blank" class="btn btn-warning" id="infinitepay" href='<?= $url ?>'>Efetuar pagamento</a>
                <?php endif; ?>
                <?php if($configuration['usar_assinatura']) : ?>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAssinatura">
                        <i class="fas fa-pencil-alt"></i> Ass. Eletrônica
                    </button>
                <?php endif; ?>
            </span>
        </div>
    </nav>

    <div class="main-page">
    <div class="sub-page">
            <header>
                <?php if ($emitente == null) : ?>
                    <div class="alert alert-danger" role="alert">
                        Você precisa configurar os dados do emitente. >>> <a href="<?=base_url()?>index.php/mapos/emitente">Configurar</a>
                    </div>
                <?php else : ?>
                    <div class="imgLogo" class="align-middle">
                        <img src="<?= $emitente->url_logo ?>" class="img-fluid" style="width:140px;">
                    </div>
                    <div class="emitente">
                        <span style="font-size: 16px;"><b><?= $emitente->nome ?></b></span></br>
                        <?php if($emitente->cnpj != "00.000.000/0000-00") : ?>
                            <span class="align-middle">CNPJ: <?= $emitente->cnpj ?></span></br>
                        <?php endif; ?>
                        <span class="align-middle">
                            <?= $emitente->rua.', '.$emitente->numero.', '.$emitente->bairro ?><br>
                            <?= $emitente->cidade.' - '.$emitente->uf.' - '.$emitente->cep ?>
                        </span>
                    </div>
                    <div class="contatoEmitente">
                        <span style="font-weight: bold;">Tel: <?= $emitente->telefone ?></span></br>
                        <span style="font-weight: bold;"><?= $emitente->email ?></span></br>
                        <span style="word-break: break-word;">Responsável: <b><?= $result->nome ?></b></span>
                    </div>
                <?php endif; ?>
            </header>
            <section>
                <div class="title">
                    <?php if ($configuration['control_2vias']) : ?><span class="via">Via cliente</span><?php endif; ?>
                    ORDEM DE SERVIÇO #<?= str_pad($result->idOs, 4, 0, STR_PAD_LEFT) ?>
                    <span class="emissao">Emissão: <?= date('d/m/Y H:i:s') ?></span>
                </div>

                <?php if ($result->dataInicial != null): ?>
                    <div class="tabela">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-secondary">
                                    <th class="text-center">STATUS</th>
                                    <th class="text-center">DATA INICIAL</th>
                                    <th class="text-center">DATA FINAL</th>
                                    <?php if ($result->garantia) : ?>
                                        <th class="text-center">GARANTIA</th>
                                    <?php endif; ?>
                                    <?php if (in_array($result->status, ['Finalizado', 'Faturado'])) : ?>
                                        <th class="text-center">VENC. GARANTIA</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center"><?= $result->status ?></td>
                                    <td class="text-center"><?= date('d/m/Y', strtotime($result->dataInicial)) ?></td>
                                    <td class="text-center"><?= $result->dataFinal ? date('d/m/Y', strtotime($result->dataFinal)) : '' ?></td>
                                    <?php if ($result->garantia) : ?>
                                        <td class="text-center"><?= $result->garantia . ' dia(s)' ?></td>
                                    <?php endif; ?>
                                    <?php if (in_array($result->status, ['Finalizado', 'Faturado'])) : ?>
                                        <td class="text-center"><?= dateInterval($result->dataFinal, $result->garantia) ?></td>
                                    <?php endif; ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="subtitle">CLIENTE</div>
                <div class="dados">
                    <div>
                        <span><b><?= $result->nomeCliente ?></b></span><br />
                    </div>
                </div>

                <?php if (!empty($equipamento)) : ?>
                    <div class="subtitle">EQUIPAMENTO</div>
                    <div class="dados">
                        <div style="text-align: justify;">
                            <?= htmlspecialchars_decode($equipamento->equipamento) ?><br>
                            Nº de série: <?= htmlspecialchars_decode($equipamento->num_serie) ?> | 
                            Marca: <?= htmlspecialchars_decode($equipamento->marca) ?> | 
                            Cor: <?= htmlspecialchars_decode($equipamento->cor) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($result->descricaoProduto) : ?>
                    <div class="subtitle">DESCRIÇÃO</div>
                    <div class="dados">
                        <div style="text-align: justify;">
                            <?= htmlspecialchars_decode($result->descricaoProduto) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($result->defeito) : ?>
                    <div class="subtitle">DEFEITO APRESENTADO</div>
                    <div class="dados">
                        <div style="text-align: justify;">
                            <?= htmlspecialchars_decode($result->defeito) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($result->observacoes) : ?>
                    <div class="subtitle">OBSERVAÇÕES</div>
                    <div class="dados">
                        <div style="text-align: justify;">
                            <?= htmlspecialchars_decode($result->observacoes) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($result->laudoTecnico) : ?>
					<div class="subtitle">PARECER TÉCNICO</div>
							<div class="dados">
									<div style="text-align: justify;">
						<?= htmlspecialchars_decode($result->laudoTecnico) ?>
						</div>
                    </div>
                <?php endif; ?>

                <?php if ($produtos) : ?>
                    <div class="tabela">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-secondary">
                                    <th>PRODUTO(S)</th>
                                    <th class="text-center" width="10%">QTD</th>
                                    <th class="text-center" width="10%">UNT</th>
                                    <th class="text-end" width="15%" >SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produtos as $p) :
                                    $totalProdutos = $totalProdutos + $p->subTotal;
                                    echo '<tr>';
                                    echo '  <td>' . $p->descricao . '</td>';
                                    echo '  <td class="text-center">' . $p->quantidade . '</td>';
                                    echo '  <td class="text-center">' . number_format($p->preco ?: $p->precoVenda, 2, ',', '.') . '</td>';
                                    echo '  <td class="text-end">R$ ' . number_format($p->subTotal, 2, ',', '.') . '</td>';
                                    echo '</tr>';
                                endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-end"><b>TOTAL PRODUTOS:</b></td>
                                    <td class="text-end"><b>R$ <?= number_format($totalProdutos, 2, ',', '.') ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <?php if ($servicos) : ?>
                    <div class="tabela">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-secondary">
                                    <th>SERVIÇO(S)</th>
                                    <th class="text-center" width="10%">QTD</th>
                                    <th class="text-center" width="10%">UNT</th>
                                    <th class="text-end" width="15%" >SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    setlocale(LC_MONETARY, 'en_US'); 
                                    foreach ($servicos as $s) :
                                        $preco = $s->preco ?: $s->precoVenda;
                                        $subtotal = $preco * ($s->quantidade ?: 1);
                                        $totalServico = $totalServico + $subtotal;
                                        echo '<tr>';
                                        echo '  <td>' . $s->nome . '</td>';
                                        echo '  <td class="text-center">' . ($s->quantidade ?: 1) . '</td>';
                                        echo '  <td class="text-center">' . number_format($preco, 2, ',', '.') . '</td>';
                                        echo '  <td class="text-end">R$ ' . number_format($subtotal, 2, ',', '.') . '</td>';
                                        echo '</tr>';
                                    endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-end"><b>TOTAL SERVIÇOS:</b></td>
                                    <td class="text-end"><b>R$ <?= number_format($totalServico, 2, ',', '.') ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if ($pagamentosParciais) : ?>
                    <div class="tabela">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-secondary">
                                    <th>PAGAMENTOS PARCIAIS</th>
                                    <th class="text-center">Pagador</th>
                                    <th class="text-center">Data</th>
                                    <th class="text-center">Forma Pagamento</th>
                                    <th class="text-end" width="15%">Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pagamentosParciais as $pagamento) :
                                    $totalParciais = $totalParciais + $pagamento->valor;
                                    echo '<tr>';
                                    echo '  <td>' . $pagamento->descricao . '</td>';
                                    echo '  <td class="text-center">' . $pagamento->nome_pagante . '</td>';
                                    echo '  <td class="text-center">' . date('d/m/Y H:i:s', strtotime($pagamento->data_pagamento)) . '</td>';
                                    echo '  <td class="text-center">' . $pagamento->forma_pgto . '</td>';
                                    echo '  <td class="text-end">' . number_format($pagamento->valor, 2, ',', '.') . '</td>';
                                    echo '</tr>';
                                endforeach; ?>
                                <tr>
                                    <td colspan="4" class="text-end"><b>TOTAL DE PAGAMENTOS PARCIAIS:</b></td>
                                    <td class="text-end"><b>R$ <?= number_format($totalParciais, 2, ',', '.') ?></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if ($totalProdutos != 0 || $totalServico != 0) : ?>
                    <div class="pagamento">
                        <div class="qrcode">
                            <?php if ($this->data['configuration']['pix_key']) : ?>
                                <div><img width="130px" src="<?= $qrCode ?>" alt="QR Code de Pagamento" /></div>
                                <div style="display: flex; flex-wrap: wrap; align-content: center;">
                                    <div style="width: 100%; text-align:center;"><i class="fas fa-camera"></i><br />Escaneie o QRCode ao lado para pagar por Pix</div>
                                    <div class="chavePix">Chave Pix: <b><?= $chaveFormatada ?></b></div>
                                </div>
                            <?php else: ?>
                                <div></div>
                                <div></div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="tabela">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th colspan="2">RESUMO DOS VALORES</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->valor_desconto != 0) : ?>
                                            <tr>
                                                <td width="65%">SUBTOTAL</td>
                                                <td>R$ <?= number_format($totalProdutos + $totalServico, 2, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td>DESCONTO</td>
                                                <td>R$ <?= number_format($result->valor_desconto != 0 ? $result->valor_desconto - ($totalProdutos + $totalServico) : 0.00, 2, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td>TOTAL</td>
                                                <td>R$ <b><?= number_format($result->valor_desconto, 2, ',', '.') ?></b></td>
                                                <input type="hidden" id="valorFinal" name="valorFinal" value="<?= $result->valor_desconto ?>" />
                                            </tr>
                                        <?php else : ?>
                                            <tr>
                                                <td style="width:290px">TOTAL</td>
                                                <td>R$ <b><?= number_format($totalProdutos + $totalServico, 2, ',', '.') ?></b></td>
                                                <input type="hidden" id="valorFinal" name="valorFinal" value="<?= $totalProdutos + $totalServico ?>" />
                                            </tr>
                                        <?php endif; ?>
                                        <?php if ($pagamentosParciais) : ?>
                                            <tr>
                                                <td style="width:290px">TOTAL DE PAGAMENTOS PARCIAIS</td>
                                                <td>R$ <?= number_format($totalParciais, 2, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <?php $valorFinal = $result->valor_desconto != 0 ? $result->valor_desconto : ($totalProdutos + $totalServico); ?>
                                                <td style="width:290px">RESTA A PAGAR</td>
                                                <td>R$ <b><?= number_format($valorFinal - $totalParciais, 2, ',', '.') ?></b></td>
                                                <input type="hidden" id="valorPagar" name="valorPagar" value="<?= $valorFinal - $totalParciais ?>" />
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
            <footer>
                <div class="detalhes">
                    <span>Data inicial: <b><?= date('d/m/Y', strtotime($result->dataInicial)) ?></b></span>
                    <span>ORDEM DE SERVIÇO <b>#<?= str_pad($result->idOs, 4, 0, STR_PAD_LEFT) ?></b></span>
                    <span>Data final: <b><?= $result->dataFinal ? date('d/m/Y', strtotime($result->dataFinal)) : '' ?></b></span>
                </div>
                <div class="assinaturas">
                    <?php 
                        $assClienteImg = $result->assClienteImg ?: base_url().'assets/img/assinatura_branco.png';
                        $assTecnicoImg = $result->assTecnicoImg ?: base_url().'assets/img/assinatura_branco.png';
                    ?>
                    <span>
                        <img src="<?=$assClienteImg?>" width="150" height="75">
                        <span>Assinatura do cliente</span>
                    </span>
                    <span>
                        <img src="<?=$assTecnicoImg?>" width="150" height="75">
                        <span>Assinatura do técnico</span>
                    </span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Modal Assinatura-->
    <div class="modal fade" id="modalAssinatura" tabindex="-1" aria-labelledby="modalAssinaturaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalAssinaturaLabel">Assinar e autorizar Ordem de Serviço</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!--Assinaturas-->
                    <?php if($configuration['usar_assinatura']): ?>
                        <div>
                            <p class="text-center">Ao assinar e enviar sua assinatura você estará autorizando a execução da ordem de serviço!</p>
                            <div class="span11">
                                <div class="span10" id="assinaturaCliente" style="text-align:center;">
                                <?php if(!$result->assClienteImg): ?>
                                    <canvas id="assCliente-pad" class="telSm" width="320" height="300"></canvas>
                                    <canvas id="assCliente-pad" class="telMd" width="370" height="300"></canvas>
                                    <canvas id="assCliente-pad" class="padPc" width="460" height="300"></canvas>
                                    <p style="margin-top: 10px;"><input type="text" name="nomeAssinatura" id="nomeAssinatura" placeholder="Nome e Sobrenome*" class="text-center"></p>
                                    <h4>Assinatura do Cliente</h4>
                                <?php else: ?>
                                    <img src="<?=$result->assClienteImg?>" class="img-fluid" alt="">
                                    <h4>Assinatura do Cliente</h4>
                                    <p>Em <?=date('d/m/Y H:i:s', strtotime($result->assClienteData))?></p>
                                    <p>IP: <?=$result->assClienteIp ?></p>
                                <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Fim assinaturas -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <?php if(!$result->assClienteImg): ?>
                        <button id="limparAssCliente" type="button" class="btn btn-danger">Limpar Assinatura</button>
                        <button id="salvarAssCliente" type="button" class="btn btn-success">Enviar Assinatura</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Inicio Modal visualizar anexo -->    
    <div class="modal fade" id="modalAnexo" tabindex="-1" aria-labelledby="modalAnexoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalAnexoLabel">Visualizar Anexo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="span12" id="div-visualizar-anexo" style="text-align: center">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                    <a href="" id-imagem="" class="btn btn-primary" id="download">Download</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Fim Modal visualizar anexo -->

    <footer class="footer mt-5 py-3 bg-body-secondary text-center">
        <div class="container">
            <?= date('Y'); ?> &copy; Map-OS - Versão:
            <?= $this->config->item('app_version'); ?>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/signature_pad.min.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/assinaturas.js"></script>
<script type="text/javascript" src="<?=base_url()?>assets/js/sweetalert2.all.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script type="text/javascript">
    <?php if($configuration['usar_assinatura'] && !$result->assClienteImg): ?>
        if(window.screen.width < 600 && window.screen.width > 391) {
            document.querySelector(".telSm").remove();
            document.querySelector(".padPc").remove();
        } else if(window.screen.width < 391) {
            document.querySelector(".telMd").remove();
            document.querySelector(".padPc").remove();
        } else if(window.screen.width > 600) {
            document.querySelector(".telSm").remove();
            document.querySelector(".telMd").remove();
        }
    <?php endif; ?>

    $(document).ready(function() {
        $(document).on('click', '.anexo', function(event) {
            event.preventDefault();
            var link = $(this).attr('link');
            var id = $(this).attr('imagem');
            $("#div-visualizar-anexo").html('<img src="' + link + '" alt="" class="img-fluid">');
            $("#download").attr('href', "<?php echo base_url(); ?>index.php/os/downloadanexo/" + id);
        });
        
        var valor = $('#valorFinal').val();
        var pagamentosParciais = <?=$result->totalParcial?>;
        var valorFinal = Math.round(valor * 100) - Math.round(pagamentosParciais * 100);
        var $link = $('#infinitepay');
        var href = $link.attr('href');
        var decodedHref = decodeURIComponent(href);
        var replacedHref = decodedHref.replace("precoFinalCheckout", valorFinal);
        var newHref = encodeURI(replacedHref);
        $link.attr('href', newHref);
    });
    
    window.base_url = <?=json_encode(base_url())?>;
    window.idOs     = <?=$result->idOs?>;
</script>
</body>
</html>