<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Equipamentos extends MY_Controller
{
    /**
     * author: Julio Lobo
     * email: juliolobo.info@gmail.com
     *
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('form');
        $this->load->model('equipamentos_model');
        $this->data['menuEquipamentos'] = 'Equipamentos';
    }

    public function index()
    {
        $this->gerenciar();
    }

    public function gerenciar()
    {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'vEquipamento')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para visualizar equipamentos.');
            redirect(base_url());
        }

        $this->load->library('pagination');

        $this->data['configuration']['base_url'] = site_url('equipamentos/gerenciar/');
        $this->data['configuration']['total_rows'] = $this->equipamentos_model->count('equipamentos');

        $this->pagination->initialize($this->data['configuration']);

        $this->data['results'] = $this->equipamentos_model->get('equipamentos', '*', '', $this->data['configuration']['per_page'], $this->uri->segment(3));
        // $this->data['results'] = $this->equipamentos_model->getAll();

        $this->data['view'] = 'equipamentos/equipamentos';
        return $this->layout();
    }

    public function adicionar()
    {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'aEquipamento')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para adicionar Equipamentos.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('equipamento', 'Equipamento', 'trim|required');
        $this->form_validation->set_rules('num_serie', 'Numero de Série', 'trim|required');
        $this->form_validation->set_rules('marca', 'Marca', 'trim|required');
        $this->form_validation->set_rules('cor', 'cor', 'trim|required');

        if ($this->input->post()) {
            if ($this->equipamentos_model->getByNumSerie($this->input->post('num_serie'))) {
                $this->data['custom_error'] = '<div class="form_error"><p>Equipamento já cadastrado.</p></div>';
            } else {
                if ($this->form_validation->run() == false) {
                    $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
                } else {
                    $data = [
                        'equipamento' => set_value('equipamento'),
                        'num_serie' => set_value('num_serie'),
                        'marca' => set_value('marca'),
                        'modelo' => set_value('modelo'),
                        'cor' => set_value('cor'),
                        'patrimonio' => set_value('patrimonio'),
                        'descricao' => set_value('descricao'),
                    ];

                    if (is_numeric($id = $this->equipamentos_model->add('equipamentos', $data, true))) {
                        $this->session->set_flashdata('success', 'Equipamento adicionado com sucesso!');
                        log_info('Adicionou o Equipamento ID: '.$id);
                        redirect(site_url('equipamentos/editar/').$id);
                    } else {
                        $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro.</p></div>';
                    }
                }
            }
        }
        $this->data['view'] = 'equipamentos/adicionarEquipamento';
        return $this->layout();
    }

    public function adicionarViaOs()
    {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'aEquipamento')) {
            echo json_encode(['result' => false, 'message' => 'Você não tem permissão para adicionar Equipamento.']);
            return;
        }

        $data = $this->input->post();
        $cliente_id = $data['cliente_id'];
        unset($data['cliente_id']);

        if (!$cliente_id) {
            echo json_encode(['result' => false, 'message' => 'Selecione um cliente.']);
            return;
        }

        if (empty($data)) {
            echo json_encode(['result' => false, 'message' => 'Erro ao tentar adicionar Equipamento.']);
            return;
        }

        if ($this->equipamentos_model->getByNumSerie($data['num_serie'])) {
            echo json_encode(['result' => false, 'message' => 'Número de série de Equipamento já cadastrado.']);
            return;
        }

        if (empty($data['equipamento']) || 
            empty($data['num_serie']) || 
            empty($data['marca']) || 
            empty($data['cor'])
        ) {
            echo json_encode(['result' => false, 'message' => 'Informe todos os campos obrigatórios.']);
            return;
        }

        if (is_numeric($id = $this->equipamentos_model->add('equipamentos', $data, true))) {
            $this->vincularEquipamento($cliente_id, $id);
            log_info('Adicionou o Equipamento ID: '.$id);            
            echo json_encode(['result' => true, 'message' => 'Equipamento adicionado com sucesso!', 'id' => $id]);
            return;
        }

        echo json_encode(['result' => false, 'message' => 'Erro ao tentar adicionar Equipamento.']);
        return;
        
    }

    public function editar()
    {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'eEquipamento')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para editar Equipamentos.');
            redirect(base_url());
        }
        $this->load->library('form_validation');
        $this->data['custom_error'] = '';
        
        $this->form_validation->set_rules('equipamento', 'Equipamento', 'trim|required');
        $this->form_validation->set_rules('num_serie', 'Numero de Série', 'trim|required');
        $this->form_validation->set_rules('marca', 'Marca', 'trim|required');
        $this->form_validation->set_rules('cor', 'cor', 'trim|required');

        if ($this->input->post()) {
            if ($this->form_validation->run() == false) {
                $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
            } else {
                $data = [
                    'equipamento' => set_value('equipamento'),
                    'num_serie' => set_value('num_serie'),
                    'marca' => set_value('marca'),
                    'modelo' => set_value('modelo'),
                    'cor' => set_value('cor'),
                    'patrimonio' => set_value('patrimonio'),
                    'descricao' => set_value('descricao'),
                ];

                if ($this->equipamentos_model->edit('equipamentos', $data, 'idEquipamentos', $this->input->post('idEquipamentos')) == true) {
                    $this->session->set_flashdata('success', 'Equipamento editado com sucesso!');
                    log_info('Alterou um equipamento. ID: ' . $this->input->post('idEquipamentos'));
                    redirect(site_url('equipamentos/editar/') . $this->input->post('idEquipamentos'));
                } else {
                    $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um errro.</p></div>';
                }
            }
        }

        $this->data['result'] = $this->equipamentos_model->getById($this->uri->segment(3));
        $this->data['clientes'] = $this->equipamentos_model->getClientes($this->uri->segment(3));

        $this->data['view'] = 'equipamentos/editarEquipamento';
        return $this->layout();
    }

    public function visualizar()
    {
        if (!$this->uri->segment(3) || !is_numeric($this->uri->segment(3))) {
            $this->session->set_flashdata('error', 'Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('mapos');
        }

        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'vEquipamento')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para visualizar Equipamentos.');
            redirect(base_url());
        }

        $this->data['custom_error'] = '';
        $this->data['result'] = $this->equipamentos_model->getById($this->uri->segment(3));
        $this->data['clientes'] = $this->equipamentos_model->getClientes($this->uri->segment(3));
        $this->data['ordens'] = $this->equipamentos_model->getOsByEquipamento($this->uri->segment(3));
        $this->data['view'] = 'equipamentos/visualizar';
        
        return $this->layout();
    }

    public function vincularCliente()
    {
        $idClientes = $this->input->post('idClientes');
        $idEquipamentos = $this->input->post('idEquipamentos');

        $data = [
            'cliente_id' => $idClientes,
            'equipamento_id' => $idEquipamentos
        ];

        if ($this->equipamentos_model->checkClienteVinculado($idEquipamentos, $idClientes)) {
            echo json_encode(['result' => false, 'message' => 'Esse cliente já está vinculado']);
            exit;
        }

        if ($this->equipamentos_model->add('equipamentos_clientes', $data) == true) {
            log_info('Vinculou cliente a um Equipamento. ID (Equipamento): ' . $idEquipamentos);
            echo json_encode(['result' => true]);
        } else {
            echo json_encode(['result' => false, 'message' => 'Ocorreu um erro ao tentar vincular cliente.']);
        }
    }

    public function desvincularCliente()
    {
        $idClientes = $this->input->post('idClientes');
        $idEquipamentos = $this->input->post('idEquipamentos');

        if ($this->equipamentos_model->desvincularCliente($idEquipamentos, $idClientes)) {
            log_info('Desvinculou cliente de um Equipamento. ID (Equipamento): ' . $idEquipamentos);
            echo json_encode(['result' => true]);
        } else {
            echo json_encode(['result' => false]);
        }
    }

    public function excluir()
    {
        if (!$this->permission->checkPermission($this->session->userdata('permissao'), 'dEquipamento')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para excluir Equipamentos.');
            redirect(base_url());
        }

        $id = $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error', 'Erro ao tentar excluir Equipamento.');
            redirect(site_url('equipamentos/gerenciar/'));
        }

        $OSsVinculadas = $this->equipamentos_model->getOsByEquipamento(5);

        if (count($OSsVinculadas) > 0) {
            $this->session->set_flashdata('error', 'Erro ao tentar excluir Equipamento, ele está vinculado a uma OS.');
            redirect(site_url('equipamentos/gerenciar/'));
        }

        if ($this->desvincularEquipamento($id)) {
            if ($this->equipamentos_model->delete('equipamentos', 'idEquipamentos', $id)) {
                $this->session->set_flashdata('success', 'Equipamento excluido com sucesso!');
                log_info('Removeu um Equipamento. ID: ' . $id);
                redirect(site_url('equipamentos/gerenciar/'));
            } else {
                $this->session->set_flashdata('error', 'Erro ao excluir Equipamento, ele está vinculado a uma OS.');
                redirect(site_url('equipamentos/gerenciar/'));
            }
        }
    }

    public function autoCompleteEquipamento()
    {
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->equipamentos_model->autoCompleteEquipamento($q);
        }
    }

    public function autoCompleteEquipamentoByCliente($id)
    {
        if (isset($_GET['term'])) {
            $q = strtolower($_GET['term']);
            $this->equipamentos_model->autoCompleteEquipamentoByCliente($q, $id);
        }
    }

    public function vincularEquipamento($idClientes = '', $idEquipamentos = '')
    {
        $data = [
            'cliente_id' => !empty($idClientes) ? $idClientes : $this->input->post('idClientes'),
            'equipamento_id' => !empty($idEquipamentos) ? $idEquipamentos : $this->input->post('idEquipamentos')
        ];

        if ($this->equipamentos_model->checkEquipamentoVinculado($data['equipamento_id'], $data['cliente_id'])) {
            echo json_encode(['result' => false, 'message' => 'Esse Equipamento já está vinculado']);
            exit;
        }

        if ($this->equipamentos_model->add('equipamentos_clientes', $data) == true) {
            log_info('Vinculou equipamento a um Cliente. ID (Cliente): ' . $data['cliente_id']);
            if ($idClientes) {
                return true;
            }
            echo json_encode(['result' => true]);
        } else {
            $return = ['result' => false, 'message' => 'Ocorreu um erro ao tentar vincular equipamento.'];
            if ($idClientes) {
                return $return;
            }
            echo json_encode($return);
        }
    }

    public function desvincularEquipamento($idEquipamentos)
    {
        $sucesso = false;
        $clientes = $this->equipamentos_model->getClientes($idEquipamentos);

        if (!$clientes) {
            return true;
        }

        foreach ($clientes as $cliente) {
            $sucesso = $this->equipamentos_model->desvincularCliente($idEquipamentos, $cliente->idClientes);
        }

        return $sucesso;
    }

    public function listaEquipamentosByCliente()
    {
        $equipamentos = $this->equipamentos_model->getEquipamentosByCliente($this->uri->segment(3));
        echo json_encode($equipamentos);
    }
}
