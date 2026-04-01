<link rel="stylesheet" href="<?= base_url() ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-wrench"></i>
                </span>
                <h5>Editar Equipamento</h5>
            </div>
            <div class="widget-content nopadding tab-content">
                <ul class="nav nav-tabs">
                    <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes</a></li>
                    <li id="tabClientes"><a href="#tab2" data-toggle="tab">Clientes / Proprietários</a></li>
                </ul>
                <?php if ($custom_error != '') :
                    echo '<div class="alert alert-danger">' . $custom_error . '</div>';
                endif; ?>
                <form action="<?= current_url() ?>" id="formEquipamento" method="post" class="form-horizontal">
                    <?=form_hidden('idEquipamentos', $result->idEquipamentos)?>
                    <div class="widget-content nopadding tab-content">
                        <div class="tab-pane active" id="tab1">
                            <div class="control-group">
                                <label for="equipamento" class="control-label">Equipamento<span class="required">*</span></label>
                                <div class="controls">
                                    <input id="equipamento" maxlength="150" type="text" name="equipamento" value="<?=$result->equipamento?>" />
                                </div>
                            </div>
                            <div class="control-group">
                                <label for="num_serie" class="control-label">Numero de Série<span class="required">*</span></label>
                                <div class="controls">
                                    <input id="num_serie" maxlength="80" type="text" name="num_serie" value="<?=$result->num_serie?>" />
                                </div>
                            </div>
                            <div class="control-group">
                                <label for="marca" class="control-label">Marca<span class="required">*</span></label>
                                <div class="controls">
                                    <input id="marca" maxlength="100" type="text" name="marca" value="<?=$result->marca?>" />
                                </div>
                            </div>
                            <div class="control-group">
                                <label for="modelo" class="control-label">Modelo</label>
                                <div class="controls">
                                    <input id="modelo" maxlength="80" type="text" name="modelo" value="<?=$result->modelo?>" />
                                </div>
                            </div>
                            <div class="control-group">
                                <label for="cor" class="control-label">Cor<span class="required">*</span></label>
                                <div class="controls">
                                    <input id="cor" maxlength="45" type="text" name="cor" value="<?=$result->cor?>" />
                                </div>
                            </div>
                            <div class="control-group">
                                <label for="patrimonio" class="control-label">Patrimônio</label>
                                <div class="controls">
                                    <input id="patrimonio" maxlength="45" type="text" name="patrimonio" value="<?=$result->patrimonio?>" />
                                </div>
                            </div>
                            <div class="control-group" style="margin-bottom: 15px;">
                                <label for="descricao" class="control-label">Descrição</label>
                                <div class="controls">
                                    <textarea class="span6 editor" name="descricao" id="descricao" cols="30" rows="5"><?=$result->descricao?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="tab2" style="padding: 20px 5px;">
                            <div class="span12 well" style="padding: 1%; margin-left: 0">
                                <div class="span10">
                                    <input type="hidden" name="idClientes" id="idClientes" />
                                    <input type="hidden" name="idEquipamentos" id="idEquipamentos" value="<?=$result->idEquipamentos?>" />
                                    <label for="">Cliente / Proprietarios</label>
                                    <input type="text" class="span12" name="cliente" id="cliente" placeholder="digite o nome do cliente que é proprietário deste veículo" />
                                </div>
                                <div class="span2">
                                    <label for="">&nbsp;</label>
                                    <button type="button" id="sendCliente" class="button btn btn-mini btn-success" style="max-width: 160px">
                                        <span class="button__icon"><i class='bx bx-plus-circle'></i></span>
                                        <span class="button__text2"> Adicionar</span>
                                    </button>
                                </div>
                            </div>
                            <div id="listaEquipamentos">
                                <div class="widget-box" id="divClientes">
                                    <div class="widget_content nopadding">
                                        <table width="100%" class="table table-bordered" id="tblClientes">
                                            <thead>
                                                <tr>
                                                    <th>Nº.</th>
                                                    <th>NOME</th>
                                                    <th>CPF/CNPJ</th>
                                                    <th>TELEFONE</th>
                                                    <th>EMAIL</th>
                                                    <th>AÇÕES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $totals = 0;
                                                foreach ($clientes as $s) :
                                                    echo '<tr>';
                                                    echo '<td>' . $s->idClientes . '</td>';
                                                    echo '<td><a href="' . base_url() . 'index.php/clientes/visualizar/' . $s->idClientes . '" style="margin-right: 1%">' .$s->nomeCliente. '</a></td>';
                                                    echo '<td>' . $s->documento . '</td>';
                                                    echo '<td>' . $s->telefone . '</td>';
                                                    echo '<td>' . $s->email . '</td>';
                                                    echo '<td><span idAcao="' . $s->idClientes . '" title="Desvincular Cliente" class="btn-nwe4 cliente"><i class="bx bx-trash-alt bx-xs"></i></span></td>';
                                                    echo '</tr>';
                                                endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="span12">
                            <div class="span6 offset3" style="display:flex;justify-content: center">
                                <button type="submit" class="button btn btn-primary" style="max-width: 160px">
                                    <span class="button__icon"><i class="bx bx-sync"></i></span>
                                    <span class="button__text2">Atualizar</span>
                                </button>
                                <a href="<?= base_url() ?>index.php/equipamentos" id="btnAdicionar" class="button btn btn-mini btn-warning" style="max-width: 160px">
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
<script type="text/javascript" src="<?= base_url() ?>assets/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/js/sweetalert2.all.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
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

        $("#cliente").autocomplete({
            source: "<?= base_url() ?>index.php/os/autoCompleteCliente",
            minLength: 2,
            select: function(event, ui) {
                $("#idClientes").val(ui.item.id);
            }
        });

        $("#sendCliente").click(function() {
            var idClientes = $("#idClientes").val();
            var idEquipamentos = "<?=$result->idEquipamentos?>"

            if (!idClientes) {
                Swal.fire({
                    type: "error",
                    title: "Atenção",
                    text: "Insira um equipamento"
                });
                return;
            }

            $("#listaEquipamentos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>index.php/equipamentos/vincularCliente",
                data: { idClientes, idEquipamentos },
                dataType: 'json',
                success: function(data) {
                    if (data.result == true) {
                        $("#listaEquipamentos").load("<?=current_url(); ?> #divClientes");
                        $("#cliente").val('').focus();
                    } else {
                        $("#listaEquipamentos").load("<?=current_url(); ?> #divClientes");
                        $("#cliente").val('').focus();
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: data.message
                        });
                    }
                }
            });
        });

        $(document).on('click', '.cliente', function(event) {
            var idClientes = $(this).attr('idAcao');
            var idEquipamentos = "<?= $result->idEquipamentos ?>"

            $("#listaEquipamentos").html("<div class='progress progress-info progress-striped active'><div class='bar' style='width: 100%'></div></div>");
            $.ajax({
                type: "POST",
                url: "<?= base_url() ?>index.php/equipamentos/desvincularCliente",
                data: { idClientes, idEquipamentos },
                dataType: 'json',
                success: function(data) {
                    if (data.result == true) {
                        $("#listaEquipamentos").load("<?=current_url()?> #divClientes");
                    } else {
                        Swal.fire({
                            type: "error",
                            title: "Atenção",
                            text: "Ocorreu um erro ao tentar desvincular cliente."
                        });
                    }
                }
            });
            return false;
        });
    });
</script>
