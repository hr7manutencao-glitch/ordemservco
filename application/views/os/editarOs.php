<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>
<script src="<?php echo base_url() ?>assets/js/sweetalert2.all.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url() ?>assets/trumbowyg/ui/trumbowyg.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/trumbowyg.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/langs/pt_br.js"></script>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/flatpickr.min.css" />

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css" />

<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title" style="margin: -20px 0 0">
                <span class="icon"><i class="fas fa-diagnoses"></i></span>
                <h5>Editar Ordem de Serviço</h5>
                <div class="buttons">
                    <?php if ($result->faturado == 0) { ?>
                        <a href="#modal-faturar" id="btn-faturar" role="button" data-toggle="modal" class="button btn btn-mini btn-danger">
                            <span class="button__icon"><i class='bx bx-dollar'></i></span> <span class="button__text">Faturar</span>
                        </a>
                    <?php } ?>
                    <a title="Visualizar OS" class="button btn btn-primary" href="<?php echo site_url() ?>/os/visualizar/<?php echo $result->idOs; ?>">
                        <span class="button__icon"><i class="bx bx-show"></i></span><span class="button__text">Visualizar OS</span>
                    </a>
                    <div class="button-container">
                        <a target="_blank" title="Imprimir Ordem de Serviço" class="button btn btn-mini btn-inverse">
                            <span class="button__icon"><i class="bx bx-printer"></i></span><span class="button__text">Imprimir</span>
                        </a>
                        <div class="cascading-buttons">
                            <a target="_blank" title="Impressão em Papel A4" class="button btn btn-mini btn-inverse" href="<?php echo site_url() ?>/os/imprimir/<?php echo $result->idOs; ?>">
                                <span class="button__icon"><i class='bx bx-file'></i></span> <span class="button__text">Papel A4</span>
                            </a>
                            <a target="_blank" title="Impressão Cupom Não Fical" class="button btn btn-mini btn-inverse" href="<?php echo site_url() ?>/os/imprimirTermica/<?php echo $result->idOs; ?>">
                                <span class="button__icon"><i class='bx bx-receipt'></i></span> <span class="button__text">Cupom 80mm</span>
                            </a>
                            <?php if ($result->garantias_id) { ?>
                                <a target="_blank" title="Imprimir Termo de Garantia" class="button btn btn-mini btn-inverse" href="<?php echo site_url() ?>/garantias/imprimirGarantiaOs/<?php echo $result->garantias_id; ?>">
                                    <span class="button__icon"><i class="bx bx-paperclip"></i></span> <span class="button__text">Termo Garantia</span>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                    <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eOs')) {
                        $this->load->model('os_model');
                        $zapnumber = preg_replace("/[^0-9]/", "", $result->celular_cliente);
                        $troca = [$result->nomeCliente, $result->idOs, $result->status, 'R$ ' . ($result->desconto != 0 && $result->valor_desconto != 0 ? number_format($result->valor_desconto, 2, ',', '.') : number_format($totalProdutos + $totalServico, 2, ',', '.')), strip_tags($result->descricaoProduto), ($emitente ? $emitente->nome : ''), ($emitente ? $emitente->telefone : ''), strip_tags($result->observacoes), strip_tags($result->defeito), strip_tags($result->laudoTecnico), date('d/m/Y', strtotime($result->dataFinal)), date('d/m/Y', strtotime($result->dataInicial)), $result->garantia . ' dias', base_url() . 'index.php/OrdemServico?id=' . $hashOs];
                        $texto_de_notificacao = $this->os_model->criarTextoWhats($texto_de_notificacao, $troca);
                        if (!empty($zapnumber)) {
                            echo '<a title="Via WhatsApp" class="button btn btn-mini btn-success" id="enviarWhatsApp" target="_blank" href="https://wa.me/send?phone=55' . $zapnumber . '&text=' . $texto_de_notificacao . '" ' . ($zapnumber == '' ? 'disabled' : '') . '>
                                <span class="button__icon"><i class="bx bxl-whatsapp"></i></span> <span class="button__text">WhatsApp</span>
                            </a>';
                        }
                    } ?>
                    <a title="Enviar por E-mail" class="button btn btn-mini btn-warning" href="<?php echo site_url() ?>/os/enviar_email/<?php echo $result->idOs; ?>">
                        <span class="button__icon"><i class="bx bx-envelope"></i></span> <span class="button__text">Via E-mail</span>
                    </a>
                </div>
            </div>
            <div class="widget-content nopadding tab-content">
                <div class="span12" id="divProdutosServicos" style=" margin-left: 0">
                    <ul class="nav nav-tabs">
                        <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes da OS</a></li>
                        <li id="tabDesconto"><a href="#tab2" data-toggle="tab">Desconto</a></li>
                        <li id="tabProdutos"><a href="#tab3" data-toggle="tab">Produtos</a></li>
                        <li id="tabServicos"><a href="#tab4" data-toggle="tab">Serviços</a></li>
                        <li id="tabAnexos"><a href="#tab5" data-toggle="tab">Anexos</a></li>
                        <li id="tabAnotacoes"><a href="#tab6" data-toggle="tab">Anotações</a></li>
                        <?php if ($configuration['usar_assinatura']): ?>
                            <li id="tabAssinatura"><a href="#tab7" data-toggle="tab">Assinaturas</a></li>
                        <?php endif; ?>
                        <li id="tabPagamentos"><a href="#tab8" data-toggle="tab">Pagamentos Parciais</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1">
                            <div class="span12" id="divCadastrarOs">
                                <form action="<?php echo current_url(); ?>" method="post" id="formOs">
                                    <?php echo form_hidden('idOs', $result->idOs) ?>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <h3>N° OS: <?php echo $result->idOs; ?></h3>
                                        <div class="span4" style="margin-left: 0">
                                            <label for="cliente">Cliente<span class="required">*</span></label>
                                            <input id="cliente" class="span12" type="text" name="cliente" value="<?php echo $result->nomeCliente ?>" />
                                            <input id="clientes_id" class="span12" type="hidden" name="clientes_id" value="<?php echo $result->clientes_id ?>" />
                                            <input id="valor" type="hidden" name="valor" value="" />
                                        </div>
                                        <div class="span4">
                                            <label for="equipamentos">Equipamento
                                                <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'aEquipamento')) : ?>
                                                    <a href="#modalAdicionarEquipamento" id="abrirmodalAdicionarEquipamento" data-toggle="modal" role="button">
                                                        <i class="bx bx-plus-circle success btn-nwe3" style="font-size: 13px;"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </label>
                                            <?php if (empty($equipamentos)) : ?>
                                                <select class="span12" name="equipamentos" id="equipamentos">
                                                    <option value="0" id="selecioneCliente">Cliente sem equipamento cadastrado</option>
                                                </select>
                                            <?php else :
                                                echo '<select class="span12" name="equipamentos" id="equipamentos">';
                                                echo '<option value="0" id="selecioneCliente">Nenhum equipamento selecionado</option>';
                                                foreach ($equipamentos as $e) :
                                                    $selected = !empty($equipamentoOs) && ($e->idEquipamentos == $equipamentoOs->equipamentos_id) ? ' selected' : '';
                                                    echo "<option value='{$e->idEquipamentos}'{$selected}>
                                                            {$e->equipamento} | {$e->modelo}| {$e->num_serie} | {$e->marca} | {$e->cor}
                                                        </option>";
                                                endforeach;
                                                echo '</select>';
                                            ?>
                                            <?php endif; ?>
                                            <input id="equipamento_id" class="span12" type="hidden" name="equipamento_id" value="0">
                                        </div>
                                        <div class="span4">
                                            <label for="tecnico">Técnico / Responsável<span class="required">*</span></label>
                                            <input id="tecnico" class="span12" type="text" name="tecnico" value="<?php echo $result->nome ?>" />
                                            <input id="usuarios_id" class="span12" type="hidden" name="usuarios_id" value="<?php echo $result->usuarios_id ?>" />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span3">
                                            <label for="status">Status<span class="required">*</span></label>
                                            <select class="span12" name="status" id="status" value="">
                                                <option <?php if ($result->status == 'Aberto') {
                                                            echo 'selected';
                                                        } ?> value="Aberto">Aberto</option>
                                                <option <?php if ($result->status == 'Orçamento') {
                                                            echo 'selected';
                                                        } ?> value="Orçamento">Orçamento</option>
                                                <option <?php if ($result->status == 'Negociação') {
                                                            echo 'selected';
                                                        } ?> value="Negociação">Negociação</option>
                                                <option <?php if ($result->status == 'Aprovado') {
                                                            echo 'selected';
                                                        } ?> value="Aprovado">Aprovado</option>
                                                <option <?php if ($result->status == 'Aguardando Peças') {
                                                            echo 'selected';
                                                        } ?> value="Aguardando Peças">Aguardando Peças</option>
                                                <option <?php if ($result->status == 'Em Andamento') {
                                                            echo 'selected';
                                                        } ?> value="Em Andamento">Em Andamento</option>
                                                <option <?php if ($result->status == 'Finalizado') {
                                                            echo 'selected';
                                                        } ?> value="Finalizado">Finalizado</option>
                                                <option <?php if ($result->status == 'Faturado') {
                                                            echo 'selected';
                                                        } ?> value="Faturado">Faturado</option>
                                                <option <?php if ($result->status == 'Cancelado') {
                                                            echo 'selected';
                                                        } ?> value="Cancelado">Cancelado</option>
                                            </select>
                                        </div>
                                        <div class="span3">
                                            <label for="dataInicial">Data Inicial<span class="required">*</span></label>
                                            <input id="dataInicial" autocomplete="off" class="span12 datepicker" type="text" name="dataInicial" value="<?php echo date('d/m/Y', strtotime($result->dataInicial)); ?>" />
                                        </div>
                                        <div class="span3">
                                            <label for="dataFinal">Data Final<span class="required">*</span></label>
                                            <input id="dataFinal" autocomplete="off" class="span12 datepicker" type="text" name="dataFinal" value="<?php echo date('d/m/Y', strtotime($result->dataFinal)); ?>" />
                                        </div>
                                        <div class="span3">
                                            <label for="garantia">Garantia (dias)</label>
                                            <input id="garantia" type="number" placeholder="Status s/g inserir nº/0" min="0" max="9999" class="span12" name="garantia" value="<?php echo $result->garantia ?>" />
                                            <?php echo form_error('garantia'); ?>
                                            <label for="termoGarantia">Termo Garantia</label>
                                            <input id="termoGarantia" class="span12" type="text" name="termoGarantia" value="<?php echo $result->refGarantia ?>" />
                                            <input id="garantias_id" class="span12" type="hidden" name="garantias_id" value="<?php echo $result->garantias_id ?>" />
                                        </div>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="descricaoProduto">
                                            <h4>Descrição Produto/Serviço</h4>
                                        </label>
                                        <textarea class="span12 editor" name="descricaoProduto" id="descricaoProduto" cols="30" rows="5"><?php echo $result->descricaoProduto ?></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="defeito">
                                            <h4>Defeito</h4>
                                        </label>
                                        <textarea class="span12 editor" name="defeito" id="defeito" cols="30" rows="5"><?php echo $result->defeito ?></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="observacoes">
                                            <h4>Observações</h4>
                                        </label>
                                        <textarea class="span12 editor" name="observacoes" id="observacoes" cols="30" rows="5"><?php echo $result->observacoes ?></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="laudoTecnico">
                                            <h4>Laudo Técnico</h4>
                                        </label>
                                        <textarea class="span12 editor" name="laudoTecnico" id="laudoTecnico" cols="30" rows="5"><?php echo $result->laudoTecnico ?></textarea>
                                    </div>
                                    <div class="span12" style="padding: 0; margin-left: 0">
                                        <div class="span6 offset3" style="display:flex;justify-content: center">
                                            <button class="button btn btn-primary" id="btnContinuar"><span class="button__icon"><i class="bx bx-sync"></i></span><span class="button__text2">Atualizar</span></button>
                                            <a href="<?php echo base_url() ?>index.php/os" class="button btn btn-mini btn-warning"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!--Desconto-->
                        <?php $total = 0;
                        foreach ($produtos as $p) {
                            $total = $total + $p->subTotal;
                        } ?>
                        <?php $totals = 0;
                        foreach ($servicos as $s) {
                            $preco = $s->preco ?: $s->precoVenda;
                            $subtotals = $preco * ($s->quantidade ?: 1);
                            $totals = $totals + $subtotals;
                        } ?>
                        <div class="tab-pane" id="tab2">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">
                                <form id="formDesconto" action="<?php echo base_url(); ?>index.php/os/adicionarDesconto" method="POST">
                                    <div id="divValorTotal">
                                        <div class="span2">
                                            <label for="">Valor Total Da OS:</label>
                                            <input class="span12 money" id="valorTotal" name="valorTotal" type="text" data-affixes-stay="true" data-thousands="" data-decimal="." name="valor" value="<?php echo number_format($totals + $total, 2, '.', ''); ?>" readonly />
                                        </div>
                                    </div>
                                    <div class="span1">
                                        <label for="">Tipo Desc.</label>
                                        <select style="width: 4em;" name="tipoDesconto" id="tipoDesconto">
                                            <option value="real">R$</option>
                                            <option value="porcento" <?= $result->tipo_desconto == "porcento" ? "selected" : "" ?>>%</option>
                                        </select>
                                        <strong><span style="color: red" id="errorAlert"></span></strong>
                                    </div>
                                    <div class="span3">
                                        <input type="hidden" name="idOs" id="idOs"
                                            value="<?php echo $result->idOs; ?>" />
                                        <label for="">Desconto</label>
                                        <input style="width: 4em;" id="desconto" name="desconto" type="text"
                                            placeholder="" maxlength="6" size="2" value="<?= $result->desconto ?>" />
                                        <strong><span style="color: red" id="errorAlert"></span></strong>
                                    </div>
                                    <div class="span2">
                                        <label for="">Total com Desconto</label>
                                        <input class="span12 money" id="resultado" type="text" data-affixes-stay="true" data-thousands="" data-decimal="." name="resultado" value="<?php echo $result->valor_desconto ?>" readonly />
                                    </div>
                                    <div class="span2">
                                        <label for="">&nbsp;</label>
                                        <button class="button btn btn-success" id="btnAdicionarDesconto">
                                            <span class="button__icon"><i class='bx bx-plus-circle'></i></span> <span class="button__text2">Aplicar</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!--Produtos-->
                        <div class="tab-pane" id="tab3">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">
                                <form id="formProdutos" action="<?php echo base_url() ?>index.php/os/adicionarProduto" method="post">
                                    <div class="span6">
                                        <input type="hidden" name="idProduto" id="idProduto" />
                                        <input type="hidden" name="idOsProduto" id="idOsProduto" value="<?php echo $result->idOs; ?>" />
                                        <input type="hidden" name="estoque" id="estoque" value="" />
                                        <label for="">Produto</label>
                                        <input type="text" class="span12" name="produto" id="produto" placeholder="Digite o nome do produto" />
                                    </div>
                                    <div class="span2">
                                        <label for="">Preço</label>
                                        <input type="text" placeholder="Preço" id="preco" name="preco" class="span12 money" data-affixes-stay="true" data-thousands="" data-decimal="." />
                                    </div>
                                    <div class="span2">
                                        <label for="">Quantidade</label>
                                        <input type="text" placeholder="Quantidade" id="quantidade" name="quantidade"
                                            class="span12" />
                                    </div>
                                    <div class="span2">
                                        <label for="">&nbsp;</label>
                                        <button class="button btn btn-success" id="btnAdicionarProduto">
                                            <span class="button__icon"><i class='bx bx-plus-circle'></i></span> <span class="button__text2">Adicionar</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="widget-box" id="divProdutos">
                                <div class="widget_content nopadding">
                                    <table width="100%" class="table table-bordered" id="tblProdutos">
                                        <thead>
                                            <tr>
                                                <th>Produto</th>
                                                <th width="8%">Quantidade</th>
                                                <th width="10%">Preço unit.</th>
                                                <th width="6%">Ações</th>
                                                <th width="10%">Sub-total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total = 0;
                                            foreach ($produtos as $p) {
                                                $total = $total + $p->subTotal;
                                                echo '<tr>';
                                                echo '<td>' . $p->descricao . '</td>';
                                                echo '<td><div align="center">' . $p->quantidade . '</td>';
                                                echo '<td><div align="center">R$: ' . ($p->preco ?: $p->precoVenda) . '</td>';
                                                echo (strtolower($result->status) != "cancelado") ? '<td><div align="center"><a href="" idAcao="' . $p->idProdutos_os . '" prodAcao="' . $p->idProdutos . '" quantAcao="' . $p->quantidade . '" title="Excluir Produto" class="btn-nwe4"><i class="bx bx-trash-alt"></i></a></td>' : '<td></td>';
                                                echo '<td><div align="center">R$: ' . number_format($p->subTotal, 2, ',', '.') . '</td>';
                                                echo '</tr>';
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" style="text-align: right"><strong>Total:</strong>
                                                </td>
                                                <td>
                                                    <div align="center"><strong>R$
                                                            <?php echo number_format($total, 2, ',', '.'); ?><input
                                                                type="hidden" id="total-venda"
                                                                value="<?php echo number_format($total, 2); ?>"></strong>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!--Serviços-->
                        <div class="tab-pane" id="tab4">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">
                                <form id="formServicos" action="<?php echo base_url() ?>index.php/os/adicionarServico"
                                    method="post">
                                    <div class="span6">
                                        <input type="hidden" name="idServico" id="idServico" />
                                        <input type="hidden" name="idOsServico" id="idOsServico"
                                            value="<?php echo $result->idOs; ?>" />
                                        <label for="">Serviço</label>
                                        <input type="text" class="span12" name="servico" id="servico"
                                            placeholder="Digite o nome do serviço" />
                                    </div>
                                    <div class="span2">
                                        <label for="">Preço</label>
                                        <input type="text" placeholder="Preço" id="preco_servico" name="preco"
                                            class="span12 money" data-affixes-stay="true" data-thousands=""
                                            data-decimal="." />
                                    </div>
                                    <div class="span2">
                                        <label for="">Quantidade</label>
                                        <input type="text" placeholder="Quantidade" id="quantidade_servico"
                                            name="quantidade" class="span12" />
                                    </div>
                                    <div class="span2">
                                        <label for="">&nbsp;</label>
                                        <button class="button btn btn-success">
                                            <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span
                                                class="button__text2">Adicionar</span></button>
                                    </div>
                                </form>
                            </div>
                            <div class="widget-box" id="divServicos">
                                <div class="widget_content nopadding">
                                    <table width="100%" class="table table-bordered" id="tblServicos">
                                        <thead>
                                            <tr>
                                                <th>Serviço</th>
                                                <th width="8%">Quantidade</th>
                                                <th width="10%">Preço</th>
                                                <th width="6%">Ações</th>
                                                <th width="10%">Sub-totals</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $totals = 0;
                                            foreach ($servicos as $s) {
                                                $preco = $s->preco ?: $s->precoVenda;
                                                $subtotals = $preco * ($s->quantidade ?: 1);
                                                $totals = $totals + $subtotals;
                                                echo '<tr>';
                                                echo '<td>' . $s->nome . '</td>';
                                                echo '<td><div align="center">' . ($s->quantidade ?: 1) . '</div></td>';
                                                echo '<td><div align="center">R$ ' . $preco . '</div></td>';
                                                echo '<td><div align="center"><span idAcao="' . $s->idServicos_os . '" title="Excluir Serviço" class="btn-nwe4 servico"><i class="bx bx-trash-alt"></i></span></div></td>';
                                                echo '<td><div align="center">R$: ' . number_format($subtotals, 2, ',', '.') . '</div></td>';
                                                echo '</tr>';
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" style="text-align: right"><strong>Total:</strong>
                                                </td>
                                                <td>
                                                    <div align="center"><strong>R$
                                                            <?php echo number_format($totals, 2, ',', '.'); ?><input
                                                                type="hidden" id="total-servico"
                                                                value="<?php echo number_format($totals, 2); ?>"></strong>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!--Anexos-->
                        <div class="tab-pane" id="tab5">
                            <div class="span12" style="padding: 1%; margin-left: 0">
                                <div class="span12 well" style="padding: 1%; margin-left: 0" id="form-anexos">
                                    <form id="formAnexos" enctype="multipart/form-data" action="javascript:;"
                                        accept-charset="utf-8" s method="post">
                                        <div class="span10">
                                            <input type="hidden" name="idOsServico" id="idOsServico"
                                                value="<?php echo $result->idOs; ?>" />
                                            <label for="">Anexo</label>
                                            <input type="file" class="span12" name="userfile[]" multiple="multiple"
                                                size="20" />
                                        </div>
                                        <div class="span2">
                                            <label for="">.</label>
                                            <button class="button btn btn-success">
                                                <span class="button__icon"><i class='bx bx-paperclip'></i></span><span
                                                    class="button__text2">Anexar</span></button>
                                        </div>
                                    </form>
                                </div>
                                <div class="span12 pull-left" id="divAnexos" style="margin-left: 0">
                                    <?php
                                    foreach ($anexos as $a) {
                                        if ($a->thumb == null) {
                                            $thumb = base_url() . 'assets/img/icon-file.png';
                                            $link = base_url() . 'assets/img/icon-file.png';
                                        } else {
                                            $thumb = $a->url . '/thumbs/' . $a->thumb;
                                            $link = $a->url . '/' . $a->anexo;
                                        }
                                        echo '<div class="span3" style="min-height: 150px; margin-left: 0">
                                                    <a style="min-height: 150px;" href="#modal-anexo" imagem="' . $a->idAnexos . '" link="' . $link . '" role="button" class="btn anexo span12" data-toggle="modal">
                                                        <img src="' . $thumb . '" alt="">
                                                    </a>
                                                </div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!--Anotações-->
                        <div class="tab-pane" id="tab6">
                            <div class="span12" style="padding: 1%; margin-left: 0">

                                <div class="span12" id="divAnotacoes" style="margin-left: 0">

                                    <a href="#modal-anotacao" id="btn-anotacao" role="button" data-toggle="modal"
                                        class="button btn btn-success" style="max-width: 160px">
                                        <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span
                                            class="button__text2">Adicionar anotação</span></a>
                                    <hr>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Data/Hora</th>
                                                <th>Anotação</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($anotacoes as $a) {
                                                echo '<tr>';
                                                echo '<td>' . date('d/m/Y H:i:s', strtotime($a->data_hora)) . '</td>';
                                                echo '<td>' . $a->anotacao . '</td>';
                                                echo '<td><span idAcao="' . $a->idAnotacoes . '" title="Excluir Anotação" class="btn-nwe4 anotacao"><i class="bx bx-trash-alt"></i></span></td>';
                                                echo '</tr>';
                                            }
                                            if (!$anotacoes) {
                                                echo '<tr><td colspan="3">Nenhuma anotação cadastrada</td></tr>';
                                            }

                                            ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        <!-- Fim tab anotações -->
                        <?php if ($configuration['usar_assinatura']): ?>
                            <!--Assinaturas-->
                            <div class="tab-pane" id="tab7">
                                <div class="span12" style="padding: 1%; margin-left: 0">
                                    <h3>Assine a Ordem de Serviço</h3>
                                    <div class="span12" style="margin:0;">
                                        <div class="span12" id="assinaturaCliente" style="text-align:center; margin:0;">
                                            <?php if (!$result->assClienteImg): ?>
                                                <canvas id="assCliente-pad" class="telSm" width="320" height="300"></canvas>
                                                <canvas id="assCliente-pad" class="telMd" width="370" height="300"></canvas>
                                                <canvas id="assCliente-pad" class="padPc" width="600" height="300"></canvas>
                                                <p style="margin-top: 10px;"><input type="text" name="nomeAssinatura" id="nomeAssinatura" placeholder="Nome e Sobrenome*" class="text-center"></p>
                                                <h4>Assinatura do Cliente</h4>
                                            <?php else: ?>
                                                <img src="<?= $result->assClienteImg ?>" width="600" alt="">
                                                <h4>Assinatura do Cliente</h4>
                                                <p>Em <?= date('d/m/Y H:i:s', strtotime($result->assClienteData)) ?></p>
                                                <p>IP: <?= $result->assClienteIp ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="span12" style="margin:0;">
                                        <div class="span12" id="assinaturaTecnico" style="text-align:center; margin:0;">
                                            <?php if (!$tecTemAssinatura && !$result->assTecnicoImg): ?>
                                                <canvas id="assTecnico-pad" class="telSm" width="320" height="300"></canvas>
                                                <canvas id="assTecnico-pad" class="telMd" width="370" height="300"></canvas>
                                                <canvas id="assTecnico-pad" class="padPc" width="600" height="300"></canvas>
                                                <h4 id="tituloAssTec">Assinatura do Técnico</h4>
                                            <?php elseif ($result->assTecnicoImg): ?>
                                                <img src="<?= $result->assTecnicoImg ?>" width="600" alt="">
                                                <h4 id="tituloAssTec">Assinatura do Técnico</h4>
                                                <p>Em <?= date('d/m/Y H:i:s', strtotime($result->assTecnicoData)) ?></p>
                                                <p>IP: <?= $result->assTecnicoIp ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="span12" style="margin:0;">
                                        <div class="span12" style="text-align:center; margin:0;">
                                            <div class="buttonsAssinaturas span12" style="display:flex; flex-wrap:wrap; justify-content:center; margin:0; margin-top:20px;">
                                                <?php
                                                if (!$result->assClienteImg):
                                                    echo '<button id="limparAssCliente" type="button" class="button btn btn-danger" title="Limpar Assinatura Cliente">';
                                                    echo '    <span class="button__icon"><i class="fas fa-eraser"></i></span>';
                                                    echo '    <span class="button__text2">Limpar Ass. Cliente</span>';
                                                    echo '</button>';
                                                endif;

                                                if (!$result->assTecnicoImg && !$tecTemAssinatura):
                                                    echo '<button id="limparAssTecnico" type="button" class="button btn btn-danger" title="Limpar Assinatura Técnico">';
                                                    echo '    <span class="button__icon"><i class="fas fa-eraser"></i></span>';
                                                    echo '    <span class="button__text2">Limpar Ass. Técnico</span>';
                                                    echo '</button>';
                                                endif;

                                                if (!$result->assClienteImg && !$result->assTecnicoImg && !$tecTemAssinatura):
                                                    echo '<button id="salvarAssCliente" type="button" class="button btn btn-success" style="margin-left:5px" title="Enviar Assinatura Cliente">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Enviar Ass. Cliente</span>';
                                                    echo '</button>';

                                                    echo '<button id="salvarAss" type="button" class="button btn btn-success" style="margin-left:5px" title="Enviar as 2 Assinaturas">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Enviar as 2 Ass.</span>';
                                                    echo '</button>';

                                                    echo '<button id="salvarAssTecnico" type="button" class="button btn btn-primary" style="margin-left:5px" title="Enviar Assinatura Técnico">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Enviar Ass. Técnico</span>';
                                                    echo '</button>';
                                                elseif (!$result->assClienteImg):
                                                    echo '<button id="salvarAssCliente" type="button" class="button btn btn-success" style="margin-left:5px" title="Enviar Assinatura Cliente">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Enviar Ass. Cliente</span>';
                                                    echo '</button>';
                                                elseif (!$result->assTecnicoImg && !$tecTemAssinatura):
                                                    echo '<button id="salvarAssTecnico" type="button" class="button btn btn-primary" style="margin-left:5px" title="Enviar Assinatura Técnico">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Enviar Ass. Técnico</span>';
                                                    echo '</button>';
                                                endif;

                                                if (!$result->assTecnicoImg && $tecTemAssinatura) {
                                                    echo '<button id="adicionarAss" type="button" class="button btn btn-primary" style="margin-left:5px" title="Adicione sua assinatura">';
                                                    echo '    <span class="button__icon"><i class="far fa-save"></i></span>';
                                                    echo '    <span class="button__text2">Adicione sua assinatura</span>';
                                                    echo '</button>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Fim tab assinaturas -->
                        <?php endif; ?>
                        <!-- Pagamentos Parciais -->
                        <div class="tab-pane" id="tab8">
                            <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'aPagamentosParciais')) : ?>
                                <div class="span12 well" style="padding: 1%; margin-left: 0">
                                    <form id="formPagamentos" action="<?= base_url() ?>index.php/os/adicionarPagamento" method="post">
                                        <div class="span3">
                                            <label for="descricaoPagamento">Descrição Breve</label>
                                            <input class="span12" id="descricaoPagamento" name="descricaoPagamento" type="text" value="" />
                                        </div>
                                        <div class="span2">
                                            <label for="nome_pagante">Quem pagou</label>
                                            <input class="span12" id="nome_pagante" name="nome_pagante" type="text" value="" />
                                        </div>
                                        <div class="span2">
                                            <label for="data_pagamento">Data</label>
                                            <input class="span12 dateHoraPicker" id="data_pagamento" type="text" name="data_pagamento" value="<?= date('d/m/Y H:i') ?>" />
                                        </div>
                                        <div class="span3">
                                            <div class="span6">
                                                <label for="forma_pgto">Forma de pgto</label>
                                                <select name="forma_pgto" id="forma_pgto" class="span12">
                                                    <option value="Dinheiro">Dinheiro</option>
                                                    <option value="Pix" selected>Pix</option>
                                                    <option value="Boleto">Boleto</option>
                                                    <option value="Cartão de Crédito">Cartão de Crédito</option>
                                                    <option value="Cartão de Débito">Cartão de Débito</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="Cheque Pré-datado">Cheque Pré-datado</option>
                                                    <option value="Depósito">Depósito</option>
                                                    <option value="Transferência DOC">Transferência DOC</option>
                                                    <option value="Transferência TED">Transferência TED</option>
                                                    <option value="Promissória">Promissória</option>
                                                </select>
                                            </div>
                                            <div class="span6">
                                                <label for="valorPagamento">Valor</label>
                                                <input style="width: 100%;" id="valorPagamento" name="valor" type="text" class="money" />
                                            </div>
                                        </div>
                                        <div class="span2">
                                            <label for="">&nbsp;</label>
                                            <input type="hidden" name="idOs" id="idOs" value="<?= $result->idOs ?>" />
                                            <input type="hidden" name="clientes_id" id="clientes_id" value="<?= $result->clientes_id; ?>" />
                                            <input type="hidden" name="cliente" id="cliente" value="<?= $result->nomeCliente ?>" />
                                            <button class="button btn btn-success" id="btnAdicionarPagamento">
                                                <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">Adicionar</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>
                            <div id="listaPagamentos">
                                <div class="widget-box" id="divPagamentos">
                                    <div class="widget_content nopadding">
                                        <table width="100%" class="table table-bordered" id="tblPagamentos">
                                            <thead>
                                                <tr>
                                                    <th>Descrição</th>
                                                    <th>Pagador</th>
                                                    <th>Data</th>
                                                    <th>Forma Pagamento</th>
                                                    <th>Valor</th>
                                                    <th width="10%" class="textCenter">Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($pagamentosParciais) :
                                                    $pagamentosTotais = 0;
                                                    foreach ($pagamentosParciais as $pagamento) :
                                                ?>
                                                        <tr>
                                                            <td><?= $pagamento->descricao ?></td>
                                                            <td><?= $pagamento->nome_pagante ?></td>
                                                            <td><?= date('d/m/Y H:i:s', strtotime($pagamento->data_pagamento)) ?></td>
                                                            <td><?= $pagamento->forma_pgto ?></td>
                                                            <td>R$ <?= number_format($pagamento->valor, 2, ',', '.') ?></td>
                                                            <td class="textCenter">
                                                                <a href="<?= base_url() ?>index.php/os/imprimirRecibo/<?= $pagamento->id ?>" target="_blank" alt="Imprimir Recibo" title="Imprimir Recibo" class="btn-nwe"><i class="bx bx-printer bx-xs"></i></a>
                                                                <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'dPagamentosParciais')) : ?>
                                                                    <a href="#modalExcluirPagamento" role="button" data-toggle="modal" idPagamento="<?= $pagamento->id ?>" title="Excluir pagamento" class="btn-nwe4 modalExcluirPagamento"><i class="bx bx-trash-alt bx-xs"></i></span>
                                                                    <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                        $pagamentosTotais += $pagamento->valor;
                                                    endforeach;
                                                else:
                                                    echo '<tr>';
                                                    echo '  <td colspan="7">Nenhum pagamento parcial encontrado.</td>';
                                                    echo '</tr>';
                                                endif;
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="calcResto">
                                <div class="widget-box">
                                    <div class="widget_content" style="padding:10px;">
                                        <?php if ($produtos != null) : ?>
                                            <table class="table table-bordered" id="tblProdutos">
                                                <thead>
                                                    <tr>
                                                        <th>PRODUTO</th>
                                                        <th class="textCenter" width="20%">QTD</th>
                                                        <th class="textCenter" width="20%">UNT</th>
                                                        <th class="textRight" width="30%">SUBTOTAL de Produtos</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($produtos as $p) :
                                                        echo '<tr>';
                                                        echo '<td>' . $p->descricao . '</td>';
                                                        echo '<td class="textCenter">' . $p->quantidade . '</td>';
                                                        echo '<td class="textCenter">R$ ' . $p->preco ?: $p->precoVenda . '</td>';
                                                        echo '<td class="textRight">R$ ' . number_format($p->subTotal, 2, ',', '.') . '</td>';
                                                        echo '</tr>';
                                                    endforeach; ?>
                                                    <tr>
                                                        <td colspan="4" class="textRight">
                                                            <strong><span class="mr-10">Total em Produto(s): </span>R$ <?php echo number_format($totalProdutos, 2, ',', '.'); ?></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        <?php endif; ?>
                                        <?php if ($servicos != null) : ?>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>SERVIÇO</th>
                                                        <th class="textCenter" width="20%">QTD</th>
                                                        <th class="textCenter" width="20%">UNT</th>
                                                        <th class="textRight" width="30%">SUBTOTAL de Serviços</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php setlocale(LC_MONETARY, 'en_US');
                                                    foreach ($servicos as $s) :
                                                        $preco = $s->preco ?: $s->precoVenda;
                                                        $subtotal = $preco * ($s->quantidade ?: 1);
                                                        echo '<tr>';
                                                        echo '<td>' . $s->nome . '</td>';
                                                        echo '<td class="textCenter">' . ($s->quantidade ?: 1) . '</td>';
                                                        echo '<td class="textCenter">R$ ' . $preco . '</td>';
                                                        echo '<td class="textRight">R$ ' . number_format($subtotal, 2, ',', '.') . '</td>';
                                                        echo '</tr>';
                                                    endforeach; ?>
                                                    <tr>
                                                        <td colspan="4" class="textRight">
                                                            <strong><span class="mr-10">Total em Serviço(s): </span>R$ <?php echo number_format($totalServico, 2, ',', '.'); ?></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        <?php endif; ?>
                                        <?php if ($totalProdutos != 0 || $totalServico != 0) :
                                            if ($result->valor_desconto != 0) :
                                                echo "<h5 style='text-align: right'>SUBTOTAL: R$ " . number_format($totalProdutos + $totalServico, 2, ',', '.') . "</h5>";
                                                echo $result->valor_desconto != 0 ? "<h5 style='text-align: right'>DESCONTO: R$ " . number_format($result->valor_desconto != 0 ? $result->valor_desconto - ($totalProdutos + $totalServico) : 0.00, 2, ',', '.') . "</h5>" : "";
                                                echo "<h5 style='text-align: right'>TOTAL: R$ " . number_format($result->valor_desconto, 2, ',', '.') . "</h5>";
                                            else :
                                                echo "<h5 style='text-align: right; margin-right:10px;'>TOTAL: R$ " . number_format($totalProdutos + $totalServico, 2, ',', '.') . "</h5>";
                                            endif;
                                        endif;

                                        if ($pagamentosParciais) :
                                            echo "<h5 style='text-align: right; margin-right:10px;'>Total em Pagamentos: R$ " . number_format($pagamentosTotais, 2, ',', '.') . "</h5>";

                                            if ($result->valor_desconto != 0):
                                                $resto = $result->valor_desconto - $pagamentosTotais;
                                            else:
                                                $resto = ($totalProdutos + $totalServico) - $pagamentosTotais;
                                            endif;

                                            $textoResto = $resto < 0 ? 'Ficou de crédito' : 'Resta pagar';
                                            $resto = $resto < 0 ? $resto * -1 : $resto;
                                            echo "<h4 style='text-align: right; margin-right:10px;'>" . $textoResto . ": R$ " . number_format($resto, 2, ',', '.') . "</h4>";
                                        endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fim Pagamentos Parciais -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal visualizar anexo -->
<div id="modal-anexo" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h3 id="myModalLabel">Visualizar Anexo</h3>
    </div>
    <div class="modal-body">
        <div class="span12" id="div-visualizar-anexo" style="text-align: center">
            <div class='progress progress-info progress-striped active'>
                <div class='bar' style='width: 100%'></div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
        <a href="" id-imagem="" class="btn btn-inverse" id="download">Download</a>
        <a href="" link="" class="btn btn-danger" id="excluir-anexo">Excluir Anexo</a>
    </div>
</div>

<!-- Modal cadastro anotações -->
<div id="modal-anotacao" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <form action="#" method="POST" id="formAnotacao">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Adicionar Anotação</h3>
        </div>
        <div class="modal-body">
            <div class="span12" id="divFormAnotacoes" style="margin-left: 0"></div>
            <div class="span12" style="margin-left: 0">
                <label for="anotacao">Anotação</label>
                <textarea class="span12" name="anotacao" id="anotacao" cols="30" rows="3"></textarea>
                <input type="hidden" name="os_id" value="<?php echo $result->idOs; ?>">
            </div>
        </div>
        <div class="modal-footer" style="display:flex;justify-content: center">
            <button class="btn" data-dismiss="modal" aria-hidden="true" id="btn-close-anotacao">Fechar</button>
            <button class="btn btn-primary">Adicionar</button>
        </div>
    </form>
</div>

<!-- Modal Faturar-->
<div id="modal-faturar" class="modal hide fade " tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <form id="formFaturar" action="<?php echo current_url() ?>" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Faturar OS</h3>
        </div>
        <div class="modal-body">
            <div class="span12 alert alert-info" style="margin-left: 0"> Obrigatório o preenchimento dos campos com
                asterisco.</div>
            <div class="span12" style="margin-left: 0">
                <label for="descricao">Descrição</label>
                <input class="span12" id="descricao" type="text" name="descricao"
                    value="Fatura de OS Nº: <?php echo $result->idOs; ?> " />
            </div>
            <div class="span12" style="margin-left: 0">
                <div class="span12" style="margin-left: 0">
                    <label for="cliente">Cliente*</label>
                    <input class="span12" id="cliente" type="text" name="cliente"
                        value="<?php echo $result->nomeCliente ?>" />
                    <input type="hidden" name="clientes_id" id="clientes_id" value="<?php echo $result->clientes_id ?>">
                    <input type="hidden" name="os_id" id="os_id" value="<?php echo $result->idOs; ?>">
                    <input type="hidden" name="tipoDesconto" id="tipoDesconto"
                        value="<?php echo $result->tipo_desconto; ?>">
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <?php
                $modalValorOs = $totals + $total;
                $valorDoDesconto = $result->valor_desconto == '0.00' ? $result->valor_desconto : $modalValorOs - $result->valor_desconto;
                $valorFaturar = $modalValorOs - $result->totalParcial - $valorDoDesconto;
                ?>
                <div class="span6" style="margin-left: 0">
                    <label for="valor">Valor da OS*</label>
                    <input type="hidden" id="tipo" name="tipo" value="receita" />
                    <input class="span12 money" id="valor" type="text" data-affixes-stay="true" data-thousands=""
                        data-decimal="." name="valor" readonly
                        value="<?php echo number_format($modalValorOs, 2, '.', ''); ?>" />
                </div>
                <div class="span6" style="margin-left: 2;">
                    <label for="total_parcial">Pagamento Parciais*</label>
                    <input class="span12 money" id="total_parcial" type="text" name="total_parcial" readonly
                        value="<?php echo number_format($result->totalParcial, 2, '.', ''); ?> " />
                    <strong><span style="color: red" id="resultado"></span></strong>
                </div>
                <div class="span6" style="margin-left: 0">
                    <label for="desconto">Desconto</label>
                    <input class="span12 money" id="desconto" type="text" data-affixes-stay="true" data-thousands=""
                        data-decimal="." name="desconto" readonly
                        value="<?php echo number_format($valorDoDesconto, 2, '.', ''); ?>" />
                </div>
                <div class="span6" style="margin-left: 2;">
                    <label for="valor_faturar">Valor a faturar*</label>
                    <input class="span12 money" id="valor_faturar" type="text" name="valor_faturar" readonly
                        value="<?php echo number_format($valorFaturar, 2, '.', ''); ?> " />
                    <strong><span style="color: red" id="resultado"></span></strong>
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <div class="span4" style="margin-left: 0">
                    <label for="vencimento">Data Entrada*</label>
                    <input class="span12 datepicker" autocomplete="off" id="vencimento" type="text" name="vencimento" />
                </div>
                <div class="span8" style="text-align: center;">
                    <label for="recebido">Recebido?</label>
                    <input id="recebido" type="checkbox" name="recebido" value="1" style="margin-top: 5px;" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <div id="divRecebimento" class="span8" style=" display: none">
                    <div class="span6">
                        <label for="recebimento">Data Recebimento</label>
                        <input class="span12 datepicker" autocomplete="off" id="recebimento" type="text"
                            name="recebimento" />
                    </div>
                    <div class="span6">
                        <label for="formaPgto">Forma Pgto</label>
                        <select name="formaPgto" id="formaPgto" class="span12">
                            <option value="Dinheiro">Dinheiro</option>
                            <option value="Cartão de Crédito">Cartão de Crédito</option>
                            <option value="Cartão de Débito">Cartão de Débito</option>
                            <option value="Boleto">Boleto</option>
                            <option value="Depósito">Depósito</option>
                            <option value="Pix">Pix</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="display:flex;justify-content: center">
            <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"
                id="btn-cancelar-faturar"><span class="button__icon"><i class="bx bx-x"></i></span><span
                    class="button__text2">Cancelar</span></button>
            <button class="button btn btn-danger"><span class="button__icon"><i class='bx bx-dollar'></i></span>
                <span class="button__text2">Faturar</span></button>
        </div>
    </form>
</div>

<!-- Modal Excluir Pagamento -->
<div id="modalExcluirPagamento" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h5 id="myModalLabel">Excluir Pagamento</h5>
    </div>
    <div class="modal-body">
        <input type="hidden" id="idOs" name="id" value="" />
        <h5 style="text-align: center">Deseja realmente excluir este Pagamento?</h5>
    </div>
    <div class="modal-footer" style="display:flex;justify-content: center">
        <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true">
            <span class="button__icon"><i class="bx bx-x"></i></span>
            <span class="button__text2">Cancelar</span>
        </button>
        <button class="button btn btn-danger excluirPagamento" idPagamento="">
            <span class="button__icon"><i class='bx bx-trash'></i></span>
            <span class="button__text2">Excluir</span>
        </button>
    </div>
</div>

<div id="modalAdicionarEquipamento" class="modal hide fade" style="z-index:9999 !important" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <form id="formAdicionarEquipamento" action="<?= base_url() ?>index.php/equipamentos/adicionar" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Adicionar Equipamento</h3>
        </div>
        <div class="modal-body" style="max-height: 600px; overflow-y: auto;">
            <div class="span12 alert alert-info" style="margin-left: 0"> Obrigatório o preenchimento dos campos com asterisco.</div>
            <div class="span12" style="margin-left: 0">
                <label for="equipamento_modal" class="control-label span3">Equipamento<span class="required">*</span></label>
                <div class="controls span9">
                    <input id="equipamento_modal" class="span9" maxlength="150" type="text" name="equipamento" value="" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <label for="num_serie_modal" class="control-label span3">Numero de Série<span class="required">*</span></label>
                <div class="controls span9">
                    <input id="num_serie_modal" class="span9" maxlength="80" type="text" name="num_serie" value="" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <label for="marca_modal" class="control-label span3">Marca<span class="required">*</span></label>
                <div class="controls span9">
                    <input id="marca_modal" class="span9" maxlength="100" type="text" name="marca" value="" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <label for="modelo_modal" class="control-label span3">Modelo</label>
                <div class="controls span9">
                    <input id="modelo_modal" class="span9" maxlength="100" type="text" name="modelo" value="" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <label for="cor_modal" class="control-label span3">Cor<span class="required">*</span></label>
                <div class="controls span9">
                    <input id="cor_modal" class="span9" maxlength="100" type="text" name="cor" value="" />
                </div>
            </div>
            <div class="span12" style="margin-left: 0">
                <label for="patrimonio_modal" class="control-label span3">Patrimônio</label>
                <div class="controls span9">
                    <input id="patrimonio_modal" class="span9" maxlength="100" type="text" name="patrimonio" value="" />
                </div>
            </div>

            <div class="span12" style="margin-left: 0">
                <label for="descricao_modal">Descrição</label>
                <textarea class="span12" id="descricao_modal" name="descricao"></textarea>
            </div>
        </div>
        <div class="modal-footer" style="display:flex;justify-content: center">
            <input id="clientes_id_modal" class="span12" type="hidden" name="clientes_id" value="<?= $result->clientes_id ?>" />
            <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            <button class="button btn btn-success" id="submitReceita"><span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">Adicionar Equipamento</span></button>
        </div>
    </form>
</div>

<script src="<?php echo base_url(); ?>assets/js/maskmoney.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/signature_pad.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/assinaturas.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/flatpickr.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/flatpickr-pt.js"></script>

<script type="text/javascript">
    function calcDesconto(valor, desconto, tipoDesconto) {
        var resultado = 0;
        if (tipoDesconto == 'real') {
            resultado = valor - desconto;
        }
        if (tipoDesconto == 'porcento') {
            resultado = (valor - desconto * valor / 100).toFixed(2);
        }
        return resultado;
    }

    function validarDesconto(resultado, valor) {
        if (resultado == valor) {
            return resultado = "";
        } else {
            return resultado.toFixed(2);
        }
    }
    var valorBackup = $("#valorTotal").val();

    $("#quantidade").keyup(function() {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });

    $("#quantidade_servico").keyup(function() {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });
    $('#tipoDesconto').on('change', function() {
        if (Number($("#desconto").val()) >= 0) {
            $('#resultado').val(calcDesconto(Number($("#valorTotal").val()), Number($("#desconto").val()), $("#tipoDesconto").val()));
            $('#resultado').val(validarDesconto(Number($('#resultado').val()), Number($("#valorTotal").val())));
        }
    });
    $("#desconto").keyup(function() {
        this.value = this.value.replace(/[^0-9.]/g, '');
        if ($("#valorTotal").val() == null || $("#valorTotal").val() == '') {
            $('#errorAlert').text('Valor não pode ser apagado.').css("display", "inline").fadeOut(5000);
            $('#desconto').val('');
            $('#resultado').val('');
            $("#valorTotal").val(valorBackup);
            $("#desconto").focus();

        } else if (Number($("#desconto").val()) >= 0) {
            $('#resultado').val(calcDesconto(Number($("#valorTotal").val()), Number($("#desconto").val()), $("#tipoDesconto").val()));
            $('#resultado').val(validarDesconto(Number($('#resultado').val()), Number($("#valorTotal").val())));
        } else {
            $('#errorAlert').text('Erro desconhecido.').css("display", "inline").fadeOut(5000);
            $('#desconto').val('');
            $('#resultado').val('');
        }
    });

    $("#valorTotal").focusout(function() {
        $("#valorTotal").val(valorBackup);
        if ($("#valorTotal").val() == '0.00' && $('#resultado').val() != '') {
            $('#errorAlert').text('Você não pode apagar o valor.').css("display", "inline").fadeOut(6000);
            $('#resultado').val('');
            $("#valorTotal").val(valorBackup);
            $('#resultado').val(calcDesconto(Number($("#valorTotal").val()), Number($("#desconto").val())));
            $('#resultado').val(validarDesconto(Number($('#resultado').val()), Number($("#valorTotal").val())));
            $("#desconto").focus();
        } else {
            $('#resultado').val(calcDesconto(Number($("#valorTotal").val()), Number($("#desconto").val())));
            $('#resultado').val(validarDesconto(Number($('#resultado').val()), Number($("#valorTotal").val())));
        }
    });

    $('#resultado').focusout(function() {
        if (Number($('#resultado').val()) > Number($("#valorTotal").val())) {
            $('#errorAlert').text('Desconto não pode ser maior que o Valor.').css("display", "inline").fadeOut(6000);
            $('#resultado').val('');
        }
        if ($("#desconto").val() != "" || $("#desconto").val() != null) {
            $('#resultado').val(calcDesconto(Number($("#valorTotal").val()), Number($("#desconto").val())));
            $('#resultado').val(validarDesconto(Number($('#resultado').val()), Number($("#valorTotal").val())));
        }
    });
    $(document).ready(function() {

        $(".money").maskMoney();

        $('#recebido').click(function(event) {
            var flag = $(this).is(':checked');
            if (flag == true) {
                $('#divRecebimento').show();
            } else {
                $('#divRecebimento').hide();
            }
        });

        $("#formFaturar").validate({
            rules: {
                descricao: {
                    required: true
                },
                cliente: {
                    required: true
                },
                valor: {
                    required: true
                },
                vencimento: {
                    required: true
                }

            },
            messages: {
                descricao: {
                    required: 'Campo Requerido.'
                },
                cliente: {
                    required: 'Campo Requerido.'
                },
                valor: {
                    required: 'Campo Requerido.'
                },
                vencimento: {
                    required: 'Campo Requerido.'
                }
            },
            submitHandler: function(form) {
                var dados = $(form).serialize();
                var qtdProdutos = $('#tblProdutos >tbody >tr').length;
                var qtdServicos = $('#tblServicos >tbody >tr').length;
                var qtdTotalProdutosServicos = qtdProdutos + qtdServicos;

                $('#btn-cancelar-faturar').trigger('click');

                if (qtdTotalProdutosServicos <= 0) {
                    Swal.fire({
                        type: "error",
                        title: "Atenção",
                        text: "Não é possível faturar uma OS sem serviços e/ou produtos"
                    });
                } else if (qtdTotalProdutosServicos > 0) {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url(); ?>index.php/os/faturar",
                        data: dados,
                        dataType: 'json',
                        success: function(data) {
                            if (data.result == true) {
                                window.location.reload(true);
                            } else {
                                Swal.fire({
                                    type: "error",
                                    title: "Atenção",
                                    text: "Ocorreu um erro ao tentar faturar OS."
                                });
                                $('#progress-fatura').hide();
                            }
                        }
                    });

                    return false;
                }
            }
        });
        $('#formDesconto').submit(function(e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: form.serialize(),
                beforeSend: function() {
                    Swal.fire({
                        title: 'Processando',
                        text: 'Registrando desconto...',
                        icon: 'info',
                        showCloseButton: false,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });
                },
                success: function(response) {
                    if (response.result) {
                        Swal.fire({
                            type: "success",
                            title: "Sucesso",
                            text: response.messages
                        });
                        setTimeout(function() {
                            window.location.href = window.BaseUrl + 'index.php/os/editar/' + <?php echo $result->idOs ?>;
                        }, 2000);
                    } else {
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: response.messages
                        });
                    }

                },
                error: function(response) {
                    Swal.fire({
                        type: "error",
                        title: "Atenção",
                        text: response.responseJSON.messages
                    });
                }
            });
        });

        $("#formwhatsapp").validate({
            rules: {
                descricao: {
                    required: true
                },
                cliente: {
                    required: true
                },
                valor: {
                    required: true
                },
                vencimento: {
                    required: true
                }

            },
            messages: {
                descricao: {
                    required: 'Campo Requerido.'
                },
                cliente: {
                    required: 'Campo Requerido.'
                },
                valor: {
                    required: 'Campo Requerido.'
                },
                vencimento: {
                    required: 'Campo Requerido.'
                }
            },
            submitHandler: function(form) {
                var dados = $(form).serialize();
                $('#btn-cancelar-faturar').trigger('click');
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/faturar",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {

                            window.location.reload(true);
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar  OS."
                            });
                            $('#progress-fatura').hide();
                        }
                    }
                });

                return false;
            }
        });

        $("#produto").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteProduto",
            minLength: 2,
            select: function(event, ui) {
                $("#codDeBarra").val(ui.item.codbar);
                $("#idProduto").val(ui.item.id);
                $("#estoque").val(ui.item.estoque);
                $("#preco").val(ui.item.preco);
                $("#quantidade").focus();
            }
        });

        $("#servico").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteServico",
            minLength: 2,
            select: function(event, ui) {
                $("#idServico").val(ui.item.id);
                $("#preco_servico").val(ui.item.preco);
                $("#quantidade_servico").focus();
            }
        });


        $("#cliente").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteCliente",
            minLength: 2,
            select: function(event, ui) {
                $("#clientes_id").val(ui.item.id);
                $("#clientes_id_modal").val(ui.item.id);
                populaSelectEquipamentos(ui.item.id);
            }
        });

        function populaSelectEquipamentos(idCliente) {
            $.ajax({
                url: '<?= base_url() ?>index.php/equipamentos/listaEquipamentosByCliente/' + idCliente,
                type: 'GET',
                success: function(data) {
                    var arrEquipamentos = JSON.parse(data);
                    if (arrEquipamentos.length > 0) {
                        $("#equipamentos").prop('disabled', false);
                        $("#equipamentos option[value='0']").remove();
                        $("#equipamentos").empty();
                        $("#equipamentos").append('<option value="0">Selecione um equipamento</option>');
                        for (var i = 0; i < arrEquipamentos.length; i++) {
                            $("#equipamentos").append('<option value="' + arrEquipamentos[i].idEquipamentos + '">' +
                                arrEquipamentos[i].equipamento + ' | ' +
                                arrEquipamentos[i].num_serie + ' | ' +
                                arrEquipamentos[i].marca + ' | ' +
                                arrEquipamentos[i].cor +
                                '</option>');
                        }
                    } else {
                        $("#equipamentos").prop('disabled', true);
                        $("#equipamentos").empty();
                        $("#equipamentos").append('<option value="0">Nenhum equipamento cadastrado</option>');
                    }
                }
            });
        }

        $("#equipamentos").change(function() {
            $("#equipamento_id").val($("#equipamentos").val());
        });

        $("#formAdicionarEquipamento").bind('submit', function(e) {
            e.preventDefault();
            var equipamento_modal = $('#equipamento_modal').val();
            var num_serie_modal = $('#num_serie_modal').val();
            var marca_modal = $('#marca_modal').val();
            var modelo_modal = $('#modelo_modal').val();
            var cor_modal = $('#cor_modal').val();
            var patrimonio_modal = $('#patrimonio_modal').val();
            var descricao_modal = $('#descricao_modal').val();
            var clientes_id = $('#clientes_id_modal').val();

            if (clientes_id.lenght < 1) {
                swal("Falha!", "Selecione um cliente", "error")
                return false;
            }

            if (equipamento_modal.length < 1 || num_serie_modal.length < 1 || marca_modal.length < 1 || cor_modal.length < 1) {
                swal("Falha!", "Preencha todos os campos obrigatórios", "error")
                return false;
            }

            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>index.php/equipamentos/adicionarViaOs",
                dataType: 'json',
                data: {
                    equipamento: equipamento_modal,
                    num_serie: num_serie_modal,
                    marca: marca_modal,
                    modelo: modelo_modal,
                    cor: cor_modal,
                    patrimonio: patrimonio_modal,
                    descricao: descricao_modal,
                    cliente_id: clientes_id
                },
                success: function(data) {
                    if (data.result == true) {
                        populaSelectEquipamentos(clientes_id);
                        $('#modalAdicionarEquipamento').modal('hide');
                        swal("Sucesso!", data.message, "success")
                        return false;
                    } else {
                        swal("Atenção!", data.message, "error")
                        return false;
                    }
                }
            });
        });

        $("#tecnico").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteUsuario",
            minLength: 2,
            select: function(event, ui) {
                $("#usuarios_id").val(ui.item.id);
            }
        });

        $("#termoGarantia").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteTermoGarantia",
            minLength: 1,
            select: function(event, ui) {
                if (ui.item.id) {
                    $("#garantias_id").val(ui.item.id);
                }
            }
        });

        $('#termoGarantia').on('change', function() {
            if (!$(this).val() && $("#garantias_id").val()) {
                $("#garantias_id").val('');
                Swal.fire({
                    type: "success",
                    title: "Sucesso",
                    text: "Termo de garantia removido"
                });
            }
        });

        $("#formOs").validate({
            rules: {
                cliente: {
                    required: true
                },
                tecnico: {
                    required: true
                },
                dataInicial: {
                    required: true
                }
            },
            messages: {
                cliente: {
                    required: 'Campo Requerido.'
                },
                tecnico: {
                    required: 'Campo Requerido.'
                },
                dataInicial: {
                    required: 'Campo Requerido.'
                }
            },
            errorClass: "help-inline",
            errorElement: "span",
            highlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group').addClass('error');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group').removeClass('error');
                $(element).parents('.control-group').addClass('success');
            }
        });

        $("#formProdutos").validate({
            rules: {
                preco: {
                    required: true
                },
                quantidade: {
                    required: true
                }
            },
            messages: {
                preco: {
                    required: 'Inserir o preço'
                },
                quantidade: {
                    required: 'Insira a quantidade'
                }
            },
            submitHandler: function(form) {
                var quantidade = parseInt($("#quantidade").val());
                var estoque = parseInt($("#estoque").val());

                <?php if (!$configuration['control_estoque']) {
                    echo 'estoque = 1000000';
                }; ?>

                if (estoque < quantidade) {
                    Swal.fire({
                        type: "error",
                        title: "Atenção",
                        text: "Você não possui estoque suficiente."
                    });
                } else {
                    var dados = $(form).serialize();
                    $("#divProdutos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url(); ?>index.php/os/adicionarProduto",
                        data: dados,
                        dataType: 'json',
                        success: function(data) {
                            if (data.result == true) {
                                $("#divProdutos").load("<?php echo current_url(); ?> #divProdutos");
                                $("#quantidade").val('');
                                $("#preco").val('');
                                $("#resultado").val('');
                                $("#desconto").val('');
                                $("#divValorTotal").load("<?php echo current_url(); ?> #divValorTotal");
                                $("#produto").val('').focus();
                            } else {
                                Swal.fire({
                                    type: "error",
                                    title: "Atenção",
                                    text: "Ocorreu um erro ao tentar adicionar produto."
                                });
                            }
                        }
                    });
                    return false;
                }
            }
        });

        $("#formServicos").validate({
            rules: {
                servico: {
                    required: true
                },
                preco: {
                    required: true
                },
                quantidade: {
                    required: true
                },
            },
            messages: {
                servico: {
                    required: 'Insira um serviço'
                },
                preco: {
                    required: 'Insira o preço'
                },
                quantidade: {
                    required: 'Insira a quantidade'
                },
            },
            submitHandler: function(form) {
                var dados = $(form).serialize();

                $("#divServicos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/adicionarServico",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divServicos").load("<?php echo current_url(); ?> #divServicos");
                            $("#quantidade_servico").val('');
                            $("#preco_servico").val('');
                            $("#resultado").val('');
                            $("#desconto").val('');
                            $("#divValorTotal").load("<?php echo current_url(); ?> #divValorTotal");
                            $("#servico").val('').focus();
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar adicionar serviço."
                            });
                        }
                    }
                });
                return false;
            }
        });

        $("#formAnotacao").validate({
            rules: {
                anotacao: {
                    required: true
                }
            },
            messages: {
                anotacao: {
                    required: 'Insira a anotação'
                }
            },
            submitHandler: function(form) {
                var dados = $(form).serialize();
                $("#divFormAnotacoes").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");

                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/adicionarAnotacao",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divAnotacoes").load("<?php echo current_url(); ?> #divAnotacoes");
                            $("#anotacao").val('');
                            $('#btn-close-anotacao').trigger('click');
                            $("#divFormAnotacoes").html('');
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar adicionar anotação."
                            });
                        }
                    }
                });
                return false;
            }
        });

        $("#formAnexos").validate({
            submitHandler: function(form) {
                //var dados = $( form ).serialize();
                var dados = new FormData(form);
                $("#form-anexos").hide('1000');
                $("#divAnexos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/anexar",
                    data: dados,
                    mimeType: "multipart/form-data",
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divAnexos").load("<?php echo current_url(); ?> #divAnexos");
                            $("#userfile").val('');

                        } else {
                            $("#divAnexos").html('<div class="alert fade in"><button type="button" class="close" data-dismiss="alert">×</button><strong>Atenção!</strong> ' + data.mensagem + '</div>');
                        }
                    },
                    error: function() {
                        $("#divAnexos").html('<div class="alert alert-danger fade in"><button type="button" class="close" data-dismiss="alert">×</button><strong>Atenção!</strong> Ocorreu um erro. Verifique se você anexou o(s) arquivo(s).</div>');
                    }
                });
                $("#form-anexos").show('1000');
                return false;
            }
        });

        $(document).on('click', '.modalExcluirPagamento', function(event) {
            var idPagamento = $(this).attr('idPagamento');
            $('.excluirPagamento').attr('idPagamento', idPagamento);
            console.log(idPagamento);
        });

        $(document).on('click', '.excluirPagamento', function(event) {
            var idPagamento = $(this).attr('idPagamento');

            $("#listaPagamentos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
            $("#calcResto").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");

            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>os/excluirPagamento",
                dataType: 'json',
                data: "idPagamento=" + idPagamento,
                success: function(data) {
                    if (data.result == true) {
                        $('#modalExcluirPagamento').modal('hide');
                        $("#listaPagamentos").load("<?= current_url() ?> #listaPagamentos");
                        $("#calcResto").load("<?= current_url() ?> #calcResto");
                    } else {
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: data.mensagem
                        });
                    }
                }
            });
        });

        $(document).on('click', 'a', function(event) {
            var idProduto = $(this).attr('idAcao');
            var quantidade = $(this).attr('quantAcao');
            var produto = $(this).attr('prodAcao');
            var idOS = "<?php echo $result->idOs ?>"
            if ((idProduto % 1) == 0) {
                $("#divProdutos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/excluirProduto",
                    data: "idProduto=" + idProduto + "&quantidade=" + quantidade + "&produto=" + produto + "&idOs=" + idOS,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divProdutos").load("<?php echo current_url(); ?> #divProdutos");
                            $("#divValorTotal").load("<?php echo current_url(); ?> #divValorTotal");
                            $("#resultado").val('');
                            $("#desconto").val('');

                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar excluir produto."
                            });
                        }
                    }
                });
                return false;
            }

        });

        $(document).on('click', '.servico', function(event) {
            var idServico = $(this).attr('idAcao');
            var idOS = "<?php echo $result->idOs ?>"
            if ((idServico % 1) == 0) {
                $("#divServicos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/excluirServico",
                    data: "idServico=" + idServico + "&idOs=" + idOS,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divServicos").load("<?php echo current_url(); ?> #divServicos");
                            $("#divValorTotal").load("<?php echo current_url(); ?> #divValorTotal");
                            $("#resultado").val('');
                            $("#desconto").val('');

                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar excluir serviço."
                            });
                        }
                    }
                });
                return false;
            }
        });

        $(document).on('click', '.anexo', function(event) {
            event.preventDefault();
            var link = $(this).attr('link');
            var id = $(this).attr('imagem');
            var url = '<?php echo base_url(); ?>index.php/os/excluirAnexo/';
            $("#div-visualizar-anexo").html('<img src="' + link + '" alt="">');
            $("#excluir-anexo").attr('link', url + id);

            $("#download").attr('href', "<?php echo base_url(); ?>index.php/os/downloadanexo/" + id);

        });

        $(document).on('click', '#excluir-anexo', function(event) {
            event.preventDefault();
            var link = $(this).attr('link');
            var idOS = "<?php echo $result->idOs ?>"
            $('#modal-anexo').modal('hide');
            $("#divAnexos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");

            $.ajax({
                type: "POST",
                url: link,
                dataType: 'json',
                data: "idOs=" + idOS,
                success: function(data) {
                    if (data.result == true) {
                        $("#divAnexos").load("<?php echo current_url(); ?> #divAnexos");
                    } else {
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: data.mensagem
                        });
                    }
                }
            });
        });

        $(document).on('click', '.anotacao', function(event) {
            var idAnotacao = $(this).attr('idAcao');
            var idOS = "<?php echo $result->idOs ?>"
            if ((idAnotacao % 1) == 0) {
                $("#divAnotacoes").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>index.php/os/excluirAnotacao",
                    data: "idAnotacao=" + idAnotacao + "&idOs=" + idOS,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#divAnotacoes").load("<?php echo current_url(); ?> #divAnotacoes");

                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar excluir Anotação."
                            });
                        }
                    }
                });
                return false;
            }
        });

        //$(".datepicker").datepicker({
        //    dateFormat: 'dd/mm/yy'
        //});

        $('.editor').trumbowyg({
            lang: 'pt_br',
            semantic: {
                'strikethrough': 's',
            }
        });

        $(".datepicker").flatpickr({
            dateFormat: 'd/m/Y',
            locale: "pt"
        });

        $(".dateHoraPicker").flatpickr({
            enableTime: true,
            dateFormat: "d/m/Y H:i",
            locale: "pt"
        });

        $("#formPagamentos").validate({
            rules: {
                nome_pagante: {
                    required: true
                },
                data_pagamento: {
                    required: true
                },
                valor: {
                    required: true
                },
            },
            messages: {
                nome_pagante: {
                    required: 'Insira o nome de quem pagou'
                },
                data_pagamento: {
                    required: 'Insira a data de pagamento'
                },
                valor: {
                    required: 'Insira o valor'
                },
            },
            submitHandler: function(form) {
                var dados = $(form).serialize();

                $("#listaPagamentos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $("#calcResto").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
                $.ajax({
                    type: "POST",
                    url: "<?= base_url() ?>index.php/os/adicionarPagamento",
                    data: dados,
                    dataType: 'json',
                    success: function(data) {
                        if (data.result == true) {
                            $("#listaPagamentos").load("<?= current_url() ?> #listaPagamentos");
                            $("#calcResto").load("<?= current_url() ?> #calcResto");
                            $("#nome_pagante").val('');
                            $("#data_pagamento").val('');
                            $("#valorPagamento").val('');
                            $("#titulo").val('').focus();
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Atenção",
                                text: "Ocorreu um erro ao tentar adicionar pagamento."
                            });
                        }
                    }
                });
                return false;
            }
        });

        $(document).on('click', '.modalExcluirPagamento', function(event) {
            var idPagamento = $(this).attr('idPagamento');
            $('.excluirPagamento').attr('idPagamento', idPagamento);
            console.log(idPagamento);
        });

        $(document).on('click', '.excluirPagamento', function(event) {
            var idPagamento = $(this).attr('idPagamento');

            $("#listaPagamentos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
            $("#calcResto").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");

            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>index.php/os/excluirPagamento",
                dataType: 'json',
                data: "idPagamento=" + idPagamento,
                success: function(data) {
                    if (data.result == true) {
                        $('#modalExcluirPagamento').modal('hide');
                        $("#listaPagamentos").load("<?= current_url() ?> #listaPagamentos");
                        $("#calcResto").load("<?= current_url() ?> #calcResto");
                    } else {
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: data.mensagem
                        });
                    }
                }
            });
        });
    });

    <?php if ($configuration['usar_assinatura'] && (!$result->assTecnicoImg || !$result->assClienteImg)): ?>
        if (window.screen.width < 600 && window.screen.width > 391) {
            $(".telSm").remove();
            $(".padPc").remove();
        } else if (window.screen.width < 391) {
            $(".telMd").remove();
            $(".padPc").remove();
        } else if (window.screen.width > 600) {
            $(".telSm").remove();
            $(".telMd").remove();
        }

        window.base_url = <?= json_encode(base_url()) ?>;
        window.idOs = $("#idOs").val();
    <?php endif; ?>
</script>