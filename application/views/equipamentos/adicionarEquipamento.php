<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-wrench"></i>
                </span>
                <h5>Cadastro de Equipamento</h5>
            </div>
            <div class="widget-content nopadding tab-content">
                <?= $custom_error ?>
                <form action="<?= current_url() ?>" id="formEquipamento" method="post" class="form-horizontal">
                    <div class="control-group">
                        <label for="equipamento" class="control-label">Equipamento<span class="required">*</span></label>
                        <div class="controls">
                            <input id="equipamento" maxlength="150" type="text" name="equipamento" value="<?=set_value('equipamento')?>" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="num_serie" class="control-label">Numero de Série<span class="required">*</span></label>
                        <div class="controls">
                            <input id="num_serie" maxlength="80" type="text" name="num_serie" value="<?=set_value('num_serie')?>" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="marca" class="control-label">Marca<span class="required">*</span></label>
                        <div class="controls">
                            <input id="marca" maxlength="100" type="text" name="marca" value="<?=set_value('marca')?>" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="modelo" class="control-label">Modelo</label>
                        <div class="controls">
                            <input id="modelo" maxlength="80" type="text" name="modelo" value="<?=set_value('modelo')?>" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="cor" class="control-label">Cor<span class="required">*</span></label>
                        <div class="controls">
                            <input id="cor" maxlength="45" type="text" name="cor" value="<?=set_value('cor')?>" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label for="patrimonio" class="control-label">Patrimônio</label>
                        <div class="controls">
                            <input id="patrimonio" maxlength="45" type="text" name="patrimonio" value="<?=set_value('patrimonio')?>" />
                        </div>
                    </div>
                    <div class="control-group" style="margin-bottom: 15px;">
                        <label for="descricao" class="control-label">Descrição</label>
                        <div class="controls">
                            <textarea class="span6 editor" name="descricao" id="descricao" cols="30" rows="5"><?=set_value('descricao')?></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="span12">
                            <div class="span6 offset3" style="display:flex;justify-content: center">
                                <button type="submit" class="button btn btn-mini btn-success" style="max-width: 160px">
                                    <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">Adicionar</span></a>
                                </button>
                                <a href="<?= base_url() ?>equipamentos" id="btnAdicionar" class="button btn btn-mini btn-warning" style="max-width: 160px">
                                    <span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url() ?>assets/js/jquery.validate.js"></script>
<script src="<?= base_url() ?>assets/js/maskmoney.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".money").maskMoney();
        $('#formEquipamento').validate({
            rules: {
                equipamento: {
                    required: true
                },
                num_serie: {
                    required: true
                },
                marca: {
                    required: true
                },
                cor: {
                    required: true
                },
            },
            messages: {
                equipamento: {
                    required: 'Campo Requerido.'
                },
                num_serie: {
                    required: 'Campo Requerido.'
                },
                marca: {
                    required: 'Campo Requerido.'
                },
                cor: {
                    required: 'Campo Requerido.'
                },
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
    });
</script>
