<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo base_url() ?>assets/trumbowyg/ui/trumbowyg.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/trumbowyg.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/langs/pt_br.js"></script>

<style>
    .ui-datepicker {
        z-index: 9999 !important;
    }

    .trumbowyg-box {
        margin-top: 0;
        margin-bottom: 0;
    }
</style>

<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title" style="margin: -20px 0 0">
                <span class="icon">
                    <i class="fas fa-diagnoses"></i>
                </span>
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
                                <form action="<?php echo current_url(); ?>" method="post" id="formOs">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                    <div class="span12" style="padding: 1%;">
                                        <div class="span12 alert alert-info">
                                            <h5 class="text-center">Preencha os campos abaixo detalhando o que você precisa. Campos com asterisco são obrigatórios.</h5>
                                        </div>
                                    </div>
                                    <div class="span4" style="padding: 1%; margin-left: 0">
                                        <label for="equipamentos">Equipamento
                                            <a href="#modalAdicionarEquipamento" id="abrirmodalAdicionarEquipamento" data-toggle="modal" role="button">
                                                <i class="bx bx-plus-circle success btn-nwe3" style="font-size: 13px;"></i>
                                            </a>
                                        </label>
                                        <?php if (empty($equipamentos)) : ?>
                                            <select class="span12" name="equipamento_id" id="equipamentos">
                                                <option value="0" id="selecioneCliente">Cliente sem equipamento cadastrado</option>
                                            </select>
                                        <?php else :
                                            echo '<select class="span12" name="equipamento_id" id="equipamentos">';
                                            echo '<option value="0" id="selecioneCliente">Nenhum equipamento selecionado</option>';
                                            foreach ($equipamentos as $e) :
                                                echo "<option value='{$e->idEquipamentos}'>
                                                        {$e->equipamento} | {$e->modelo} | {$e->num_serie} | {$e->marca} | {$e->cor}
                                                    </option>";
                                            endforeach;
                                            echo '</select>';
                                        ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">

                                        <div class="span12">
                                            <label for="descricaoProduto">Descrição Produto/Serviço*</label>
                                            <textarea class="span12 editor" name="descricaoProduto" id="descricaoProduto" cols="30" rows="5"></textarea>
                                        </div>
                                    </div>

                                    <div class="span12" style="padding: 1%; margin-left: 0">

                                        <div class="span12">
                                            <label for="defeito">Defeito</label>
                                            <textarea class="span12 editor" name="defeito" id="defeito" cols="30" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span12">
                                            <label for="observacoes">Observações</label>
                                            <textarea class="span12 editor" name="observacoes" id="observacoes" cols="30" rows="5"></textarea>
                                        </div>
                                        
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6 offset3" style="display:flex;justify-content: center">
                                            <button class="button btn btn-success" id="btnContinuar">
                                              <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">Cadastrar</span></button>
                                            <a href="<?php echo base_url() ?>index.php/mine/os" class="button btn btn-mini btn-warning">
                                              <span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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


        $("#formOs").validate({
            rules: {
                descricaoProduto: {
                    required: true
                }
            },
            messages: {
                descricaoProduto: {
                    required: 'O campo descrição da OS é obrigatório.'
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

        $("#formAdicionarEquipamento").bind('submit', function(e) {
            e.preventDefault();
            var equipamento_modal = $('#equipamento_modal').val();
            var num_serie_modal = $('#num_serie_modal').val();
            var marca_modal = $('#marca_modal').val();
            var modelo_modal = $('#modelo_modal').val();
            var cor_modal = $('#cor_modal').val();
            var patrimonio_modal = $('#patrimonio_modal').val();
            var descricao_modal = $('#descricao_modal').val();
            var clientes_id = <?= $this->session->userdata('cliente_id') ?>;

            if (equipamento_modal.length < 1 || num_serie_modal.length < 1 || marca_modal.length < 1 || cor_modal.length < 1) {
                swal("Falha!", "Preencha todos os campos obrigatórios", "error")
                return false;
            }

            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>index.php/mine/adicionarEquipamento",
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

        $("#testandoSelect").click(function(e) {
            var idCliente = <?= $this->session->userdata('cliente_id') ?>;
            populaSelectEquipamentos(idCliente);
        });
        
        function populaSelectEquipamentos(idCliente) {
            $.ajax({
                type: 'POST',
                url: '<?= base_url() ?>index.php/mine/listaEquipamentosByCliente/',
                dataType: 'json',
                data: {
                    idCliente: idCliente
                },
                success: function(arrEquipamentos) {
                    if (arrEquipamentos.length > 0) {
                        const $equip = $('#equipamentos');
                        $equip.prop('disabled', false)
                                .empty()
                                .append('<option value="0">Nenhum equipamento selecionado</option>');
                        arrEquipamentos.forEach(function(item) {
                            $equip.append(
                                '<option value="' + item.idEquipamentos + '">' +
                                    item.equipamento + ' | ' +
                                    item.num_serie + ' | ' +
                                    item.marca + ' | ' +
                                    item.cor +
                                '</option>'
                            );
                        });

                        const lastId = arrEquipamentos[arrEquipamentos.length - 1].idEquipamentos;
                        $equip.val(lastId);
                    } else {
                        $('#equipamentos')
                            .prop('disabled', true)
                            .empty()
                            .append('<option value="0">Nenhum equipamento cadastrado</option>');
                    }
                }
            });
        }
    });
</script>
