<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo base_url() ?>assets/trumbowyg/ui/trumbowyg.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/trumbowyg.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/langs/pt_br.js"></script>

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css" />

<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <h5>Cadastro de OS</h5>
            </div>
            <div class="widget-content nopadding tab-content">
                <div class="span12" id="divProdutosServicos" style=" margin-left: 0">

                    <ul class="nav nav-tabs">
                        <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes da OS</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1">
                            <div class="span12" id="divCadastrarOs">
                                <?php if ($custom_error == true) { ?>
                                    <div class="span12 alert alert-danger" id="divInfo" style="padding: 1%;">Dados incompletos, verifique os campos com asterisco ou se selecionou corretamente cliente, responsável e garantia.<br />Ou se tem um cliente e um termo de garantia cadastrado.</div>
                                <?php
                                } ?>
                                <form action="<?php echo current_url(); ?>" method="post" id="formOs">
                                    <div class="span12" style="padding: 1%">
                                        <div class="span4">
                                            <label for="cliente">Cliente<span class="required">*</span></label>
                                            <input id="cliente" class="span12" type="text" name="cliente" value="" />
                                            <input id="clientes_id" class="span12" type="hidden" name="clientes_id" value="" />
                                        </div>
                                        <div class="span4">
                                            <label for="equipamentos">Equipamento 
                                                <?php if($this->permission->checkPermission($this->session->userdata('permissao'), 'aEquipamento')) : ?>
                                                    <a href="#modalAdicionarEquipamento" id="abrirmodalAdicionarEquipamento" data-toggle="modal" role="button" style="display:none">
                                                        <i class="bx bx-plus-circle success btn-nwe3" style="font-size: 13px;"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </label>
                                            <select class="span12 disabled" name="equipamentos" id="equipamentos" disabled>
                                                <option value="0" id="selecioneCliente">Escolha um cliente</option>
                                            </select>
                                            <input id="equipamento_id" class="span12" type="hidden" name="equipamento_id" value="0">
                                        </div>
                                        <div class="span4">
                                            <label for="tecnico">Técnico / Responsável<span class="required">*</span></label>
                                            <input id="tecnico" class="span12" type="text" name="tecnico" value="<?= $this->session->userdata('nome_admin'); ?>" />
                                            <input id="usuarios_id" class="span12" type="hidden" name="usuarios_id" value="<?= $this->session->userdata('id_admin'); ?>" />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span3">
                                            <label for="status">Status<span class="required">*</span></label>
                                            <select class="span12" name="status" id="status" value="">
                                                <option value="Aberto">Aberto</option>
                                                <option value="Orçamento">Orçamento</option>
                                                <option value="Negociação">Negociação</option>
                                                <option value="Aprovado">Aprovado</option>
                                                <option value="Aguardando Peças">Aguardando Peças</option>
                                                <option value="Em Andamento">Em Andamento</option>
                                                <option value="Finalizado">Finalizado</option>
                                                <option value="Faturado">Faturado</option>
                                                <option value="Cancelado">Cancelado</option>
                                            </select>
                                        </div>
                                        <div class="span3">
                                            <label for="dataInicial">Data Inicial<span class="required">*</span></label>
                                            <input id="dataInicial" autocomplete="off" class="span12 datepicker" type="text" name="dataInicial" value="<?php echo date('d/m/Y'); ?>" />
                                        </div>
                                        <div class="span3">
                                            <label for="dataFinal">Data Final<span class="required">*</span></label>
                                            <input id="dataFinal" autocomplete="off" class="span12 datepicker" type="text" name="dataFinal" value="" />
                                        </div>
                                        <div class="span3">
                                            <label for="garantia">Garantia (dias)</label>
                                            <input id="garantia" type="number" placeholder="Status s/g inserir nº/0" min="0" max="9999" class="span12" name="garantia" value="" />
                                            <?php echo form_error('garantia'); ?>
                                            <label for="termoGarantia">Termo Garantia</label>
                                            <input id="termoGarantia" class="span12" type="text" name="termoGarantia" value="" />
                                            <input id="garantias_id" class="span12" type="hidden" name="garantias_id" value="" />
                                        </div>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="descricaoProduto">
                                            <h4>Descrição Produto/Serviço</h4>
                                        </label>
                                        <textarea class="span12 editor" name="descricaoProduto" id="descricaoProduto" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="defeito">
                                            <h4>Defeito</h4>
                                        </label>
                                        <textarea class="span12 editor" name="defeito" id="defeito" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="observacoes">
                                            <h4>Observações</h4>
                                        </label>
                                        <textarea class="span12 editor" name="observacoes" id="observacoes" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="laudoTecnico">
                                            <h4>Laudo Técnico</h4>
                                        </label>
                                        <textarea class="span12 editor" name="laudoTecnico" id="laudoTecnico" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6 offset3" style="display:flex">
                                            <button class="button btn btn-success" id="btnContinuar">
                                              <span class="button__icon"><i class='bx bx-chevrons-right'></i></span><span class="button__text2">Continuar</span></button>
                                            <a href="<?php echo base_url() ?>index.php/os" class="button btn btn-mini btn-warning" style="max-width: 160px">
                                              <span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                .
            </div>
        </div>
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
            <input id="clientes_id_modal" class="span12" type="hidden" name="clientes_id" value="" />
            <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            <button class="button btn btn-success" id="submitReceita"><span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">Adicionar Equipamento</span></button>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $("#cliente").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteCliente",
            minLength: 1,
            select: function(event, ui) {
                $("#clientes_id").val(ui.item.id);
                $("#clientes_id_modal").val(ui.item.id);
                $("#abrirmodalAdicionarEquipamento").show();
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
                            $("#equipamentos").append('<option value="' + arrEquipamentos[i].idEquipamentos + '">'
                                + arrEquipamentos[i].equipamento + ' | '
                                + arrEquipamentos[i].modelo + ' | ' 
                                + arrEquipamentos[i].num_serie + ' | '
                                + arrEquipamentos[i].marca + ' | ' 
                                + arrEquipamentos[i].cor +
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
        $("#formAdicionarEquipamento").bind('submit', function (e) {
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
                success: function (data) {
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
            minLength: 1,
            select: function(event, ui) {
                $("#usuarios_id").val(ui.item.id);
            }
        });
        $("#termoGarantia").autocomplete({
            source: "<?php echo base_url(); ?>index.php/os/autoCompleteTermoGarantia",
            minLength: 1,
            select: function(event, ui) {
                $("#garantias_id").val(ui.item.id);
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
                },
                dataFinal: {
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
                },
                dataFinal: {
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
        $(".datepicker").datepicker({
            dateFormat: 'dd/mm/yy'
        });
        $('.editor').trumbowyg({
            lang: 'pt_br',
            semantic: { 'strikethrough': 's', }
        });
    });
</script>
