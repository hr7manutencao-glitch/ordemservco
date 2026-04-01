<div class="widget-box">
    <div class="widget-title" style="margin: 0;font-size: 1.1em">
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab1">Dados do Equipamento</a></li>
            <li><a data-toggle="tab" href="#tab2">Clientes</a></li>
            <li><a data-toggle="tab" href="#tab3">Ordens de Serviço</a></li>
        </ul>
    </div>
    <div class="widget-content tab-content">
        <div id="tab1" class="tab-pane active" style="min-height: 300px">
            <div class="accordion" id="collapse-group">
                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGOne" data-toggle="collapse">
                                <span><i class='bx bx-user icon-cli' ></i></span>
                                <h5 style="padding-left: 28px">Dados do Equipamento</h5>
                            </a>
                        </div>
                    </div>
                    <div class="collapse in accordion-body" id="collapseGOne">
                        <div class="widget-content">
                            <table class="table table-bordered" style="border: 1px solid #ddd">
                                <tbody>
                                    <tr>
                                        <td style="text-align: right; width: 30%"><strong>equipamento</strong></td>
                                        <td>
                                            <?= $result->equipamento ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>num_serie</strong></td>
                                        <td>
                                            <?= $result->num_serie ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>marca</strong></td>
                                        <td>
                                            <?= $result->marca ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>modelo</strong></td>
                                        <td>
                                            <?= $result->modelo ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>cor</strong></td>
                                        <td>
                                            <?= $result->cor ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>patrimônio</strong></td>
                                        <td>
                                            <?= $result->patrimonio ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right"><strong>descrição</strong></td>
                                        <td>
                                            <?= $result->descricao ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Tab 2-->
        <div id="tab2" class="tab-pane" style="min-height: 300px">
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th>idClientes</th>
                        <th>nomeCliente</th>
                        <th>documento</th>
                        <th>telefone/celular</th>
                        <th>email</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$clientes) { ?>
                    <tr>
                        <td colspan="6">Nenhuma Cliente vinculado</td>
                    </tr>
                <?php } else { 
                    foreach ($clientes as $cliente) {
                        echo '<tr>';
                        echo '<td>' . $cliente->idClientes . '</td>';
                        echo '<td>' . $cliente->nomeCliente . '</td>';
                        echo '<td>' . $cliente->documento . '</td>';
                        echo '<td>' . $cliente->telefone.'/'.$cliente->celular.'</td>';
                        echo '<td>' . $cliente->email . '</td>';

                        echo '<td>';
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vCliente')) {
                            echo '<a href="' . base_url() . 'index.php/clientes/visualizar/' . $cliente->idClientes . '" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="fas fa-eye"></i></a>';
                        }
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eCliente')) {
                            echo '<a href="' . base_url() . 'index.php/clientes/editar/' . $cliente->idClientes . '" class="btn btn-info tip-top" title="Editar OS"><i class="fas fa-edit"></i></a>';
                        }
                        echo  '</td>';
                        echo '</tr>';
                    }
                } ?>
                </tbody>
            </table>
        </div>
        <!--Tab 3-->
        <div id="tab3" class="tab-pane" style="min-height: 300px">
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th>N° OS</th>
                        <th>Data Inicial</th>
                        <th>Data Final</th>
                        <th>Descricao</th>
                        <th>Defeito</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
            <?php if (!$ordens) { ?>
                    <tr>
                        <td colspan="6">Nenhuma OS Cadastrada</td>
                    </tr>
            <?php } else { 
                    foreach ($ordens as $r) {
                        $dataInicial = date(('d/m/Y'), strtotime($r->dataInicial));
                        $dataFinal = date(('d/m/Y'), strtotime($r->dataFinal));
                        echo '<tr>';
                        echo '<td>' . $r->idOs . '</td>';
                        echo '<td>' . $dataInicial . '</td>';
                        echo '<td>' . $dataFinal . '</td>';
                        echo '<td>' . $r->descricaoProduto . '</td>';
                        echo '<td>' . $r->defeito . '</td>';

                        echo '<td>';
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
                            echo '<a href="' . base_url() . 'index.php/os/visualizar/' . $r->idOs . '" style="margin-right: 1%" class="btn tip-top" title="Ver mais detalhes"><i class="fas fa-eye"></i></a>';
                        }
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eOs')) {
                            echo '<a href="' . base_url() . 'index.php/os/editar/' . $r->idOs . '" class="btn btn-info tip-top" title="Editar OS"><i class="fas fa-edit"></i></a>';
                        }
                        echo  '</td>';
                        echo '</tr>';
                    }
                } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal-footer" style="display:flex;justify-content: center">
        <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eEquipamento')) {
            echo '<a title="Icon Title" class="button btn btn-mini btn-info" style="min-width: 140px; top:10px" href="' . base_url() . 'equipamentos/editar/' . $result->idEquipamentos . '">
                    <span class="button__icon"><i class="bx bx-edit"></i></span> <span class="button__text2"> Editar</span>
                </a>';
        } ?>
        <a title="Voltar" class="button btn btn-mini btn-warning" style="min-width: 140px; top:10px" href="<?=site_url()?>/equipamentos">
            <span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span>
        </a>
    </div>
</div>
