<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de pagamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            width: 230mm;
            height: 100%;
            margin: 0 auto;
            padding: 0;
            font-size: 12pt;
            background: rgb(204,204,204);
            font-family: 'Kanit', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .main-page {
            width: 210mm;
            min-height: 15mm;
            margin: auto;
            padding: 10mm;
            background: white;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
        }
        .sub-page {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100mm;
            border: 1px solid #333;
            z-index: 1;

            background: 
                /* On "top" */
                repeating-linear-gradient(
                    315deg,
                    transparent,
                    transparent 10px,
                    #fff 10px,
                    #fff 20px
                ),
                /* on "bottom" */
                linear-gradient(
                    to bottom,
                    #f3f3f3,
                    #fff,
                    #fff
            );
        }

        .sub-page::after {
            content: " ";
            position: absolute;
            left: 0;
            top: 0;
            width: 189mm;
            height: 99mm;
            background: linear-gradient(90deg, rgba(255,255,255,1) 50%, rgba(255,255,255,0) 100%);
            z-index: -1;
        }

        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            width: 100%;
            border-bottom: 1px solid #DEDEDE;
        }
        header div {
            flex-grow: 1;
            padding: 10px;
        }
        header > div > span {
            display: block;
            line-height: 0.9;
        }
        header .titulo span {
            font-size: 1.875rem;
            font-weight: 600;
        }
        .idRecibo {
            font-size: 1.2rem;
            font-weight: 600;
        }
        .data {
            display: inline-block;
            background-color: #DEDEDE;
            padding: 3px;
            text-align: center;
        }

        section {
            display: flex;
            flex-direction: rows;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            min-height: 150px;
            padding: 10px;
            font-size: 1.2rem;
        }
        section .detalhes span {
            display: block;
            width: 495px;
            margin: 5px 0;
        }
        section .valor {
            width: 200px;
            height: 50px;
            background-color: #DEDEDE;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #333;
        }

        footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            height: 100px;
            background-color: #DEDEDE;
        }
        
        footer div {
            flex-grow: 1;
            padding: 5px;
            display: flex;
            align-items: center;
        }

        footer .logo img {
            max-height: 80px;
            max-width: 130px;
            margin: auto;
        }
        
        footer .emitente {
            flex-grow: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        footer .emitente span {
            display: block;
            width: 350px;
            margin: 2px 0;
            font-size: 12px;
        }
        .assinatura {
            display: flex;
            flex-direction: column;
        }
        .assinatura img {
            max-height: 60px;
            max-width: 130px;
        }
        .assinatura span {
            font-size: 12px;
            border-top: 1px solid #000;
            display: block;
            width: 150px;
            text-align: center;
        }

        @page {
            size: A4;
            margin: 0;
        }
        @media print {
            html, body {
                width: 210mm;
                height: 15mm;        
            }
            .main-page {
                margin: 0;
                border: initial;
                border-radius: initial;
                width: initial;
                min-height: initial;
                box-shadow: initial;
                background: initial;
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="main-page">
        <div class="sub-page">
            <header>
                <div class="titulo">
                    <span>RECIBO DE</span>
                    <span>PAGAMENTO</span>
                </div>
                <div>
                    <span>Recibo nº:</span>
                    <span class="idRecibo">#<?=str_pad($result->id, 5, 0, STR_PAD_LEFT)?></span>
                    <span class="data">Data: <?=date('d/m/Y H:i', strtotime($result->data_pagamento))?></span>
                </div>
                <div>
                    <span>Método de pagamento:</span>
                    <span class="idRecibo"><?=$result->forma_pgto?></span>
                    <span>OS id: <span class="idRecibo">#<?=str_pad($result->os_id, 5, 0, STR_PAD_LEFT)?></span></span>
                </div>
            </header>
            <section>
                <div class="detalhes">
                    <span><b>Recebemos de:</b> <?=$result->nome_pagante?></span>
                    <span class="valorExtenso"><b>O valor de:</b> <?=ucwords($result->valorEstenso)?></span>
                    <span><b>Referente a:</b> <?=$result->descricao?></span>
                </div>
                <div class="valor">
                    Valor: R$ <?=number_format($result->valor, 2, ',', '.')?>
                </div>
            </section>
            <footer>
                <?php if ($emitente == null) : ?>
                    <div class="alert">Você precisa configurar os dados do emitente. >>><a href="<?=base_url()?>mapos/emitente">Configurar</a></div>
                <?php else: ?>
                    <div class="logo"><img src="<?=$emitente->url_logo?>" alt="<?=$emitente->nome?>" title="<?=$emitente->nome?>" /></div>
                    <div class="emitente">
                        <?php if($emitente->cnpj != "00.000.000/0000-00") : ?>
                            <span>Doc: <?=$emitente->cnpj?></span>
                            <span><?=$emitente->rua.', '.$emitente->numero.', '.$emitente->bairro.' - '.$emitente->cidade.' - '.$emitente->uf?></span>
                            <span>E-mail: <?=$emitente->email?></span>
                            <span>Telefone: <?=$emitente->telefone?></span>
                        <?php endif; ?>
                    </div>
                    <div class="assinatura">
                        <img src="<?=$result->assinatura ?: base_url('assets/img/assinatura_branco.png')?>" />
                        <span>Assinatura recebedor</span>
                    </div>
                <?php endif; ?>
            </footer>
        </div>    
      </div>
<script type="text/javascript">
  window.print(); 
</script>
</body>
</html>