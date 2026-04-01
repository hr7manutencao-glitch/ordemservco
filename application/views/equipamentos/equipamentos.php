<style>
  select {
    width: 70px;
  }
</style>
<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon">
            <i class="fas fa-wrench"></i>
        </span>
        <h5>Equipamentos</h5>
    </div>
    <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'aEquipamento')) : ?>
        <a href="<?= base_url() ?>index.php/equipamentos/adicionar" class="button btn btn-mini btn-success" style="max-width: 160px">
            <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2"> Equipamentos</span>
        </a>
    <?php endif; ?>

    <div class="widget-box">
        <h5 style="padding: 3px 0"></h5>
        <div class="widget-content nopadding tab-content">
            <table id="tabela" class="table table-bordered ">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Equipamento</th>
                        <th>N. Série</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Cor</th>
                        <th>Patrimônio</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if (!$results) :
                            echo '<tr>
                                    <td colspan="8" style="text-align:center;">Nenhum Equipamento Cadastrado</td>
                                </tr>';
                        endif;
                        foreach ($results as $r) :
                            echo '<tr>';
                            echo '  <td>' . $r->idEquipamentos . '</td>';
                            echo '  <td><a href="' . base_url() . 'index.php/equipamentos/visualizar/' . $r->idEquipamentos . '" style="margin-right: 1%">' . $r->equipamento . '</a></td>';
                            echo '  <td>' . $r->num_serie . '</td>';
                            echo '  <td>' . $r->marca . '</td>';
                            echo '  <td>' . $r->modelo . '</td>';
                            echo '  <td>' . $r->cor . '</td>';
                            echo '  <td>' . $r->patrimonio . '</td>';
                            echo '  <td>';
                            if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vCliente')) :
                                echo '<a href="' . base_url() . 'index.php/equipamentos/visualizar/' . $r->idEquipamentos . '" style="margin-right: 1%" class="btn-nwe" title="Ver mais detalhes"><i class="bx bx-show bx-xs"></i></a>';
                            endif;
                            if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eEquipamento')) :
                                echo '<a style="margin-right: 1%" href="' . base_url() . 'index.php/equipamentos/editar/' . $r->idEquipamentos . '" class="btn-nwe3" title="Editar Equipamento"><i class="bx bx-edit bx-xs"></i></a>';
                            endif;
                            if ($this->permission->checkPermission($this->session->userdata('permissao'), 'dEquipamento')) :
                                echo '<a href="#modal-excluir" role="button" data-toggle="modal" equipamento="' . $r->idEquipamentos . '" class="btn-nwe4" title="Excluir Equipamento"><i class="bx bx-trash-alt bx-xs"></i></a>  ';
                            endif;
                            echo '</td>';
                            echo '</tr>';
                        endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <form action="<?= base_url() ?>index.php/equipamentos/excluir" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            <h5 id="myModalLabel">Excluir Equipamento</h5>
        </div>
        <div class="modal-body">
            <input type="hidden" id="idEquipamento" name="id" value="" />
            <h5 style="text-align: center">Deseja realmente excluir este Equipamento?</h5>
        </div>
        <div class="modal-footer" style="display:flex;justify-content: center">
          <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
          <button class="button btn btn-danger"><span class="button__icon"><i class='bx bx-trash'></i></span> <span class="button__text2">Excluir</span></button>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('click', 'a', function(event) {
            var equipamento = $(this).attr('equipamento');
            $('#idEquipamento').val(equipamento);
        });
    });
</script>
