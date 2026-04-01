<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OrdemServico extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('os_model');
        $this->load->model('clientes_model');
        $this->load->model('mapos_model');
        $this->load->model('equipamentos_model');
        $this->load->model('Pagamentos_parciais_model');
        $this->data['menuOs'] = 'OS';
        $this->data['hashOs'] = isset($_GET['hash']) ? $_GET['hash'] : '';
    }

    public function index()
    {
        $this->visualizar();
    }

    private function load_configuration()
    {
        $this->CI = &get_instance();
        $this->CI->load->database();
        $configuracoes = $this->CI->db->get('configuracoes')->result();

        foreach ($configuracoes as $c) {
            $this->data['configuration'][$c->config] = $c->valor;
        }
    }

    public function visualizar()
    {
        $this->load_configuration();
        if (!$this->input->get('id')) {
            $this->session->set_flashdata('error', 'Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('mine');
        }
        
        $this->data['custom_error'] = '';
        $this->data['result'] = $this->os_model->getById($this->decodeHashOs($this->input->get('id')));
        if(!$this->data['result']) {
            $this->session->set_flashdata('error', 'Item não pode ser encontrado, parâmetro não foi passado corretamente.');
            redirect('mine');
        }
        $idOs = $this->data['result']->idOs;
        $this->data['produtos'] = $this->os_model->getProdutos($idOs);
        $this->data['servicos'] = $this->os_model->getServicos($idOs);
        $this->data['anexos']   = $this->os_model->getAnexos($idOs);
        $this->data['emitente'] = $this->mapos_model->getEmitente();
        $this->data['qrCode']   = $this->os_model->getQrCode(
            $idOs,
            $this->data['configuration']['pix_key'],
            $this->data['emitente']
        );
        $this->data['chaveFormatada'] = $this->formatarChave($this->data['configuration']['pix_key']);
        $this->data['emitente'] = $this->mapos_model->getEmitente();
        log_info("[Acesso Externo] OS ID <b>{$idOs}</b> acessada externamente");
        $this->data['equipamentos'] = $this->equipamentos_model->getEquipamentosByCliente($this->data['result']->clientes_id);
        
        $this->data['equipamentoOs'] = reset($this->equipamentos_model->getEquipamentosByOS($idOs));
        
        if ($this->data['equipamentoOs']) {
            $this->data['equipamento'] = array_filter($this->data['equipamentos'], function($item) {
                return $item->idEquipamentos == $this->data['equipamentoOs']->equipamentos_id;
            });

            $this->data['equipamento'] = reset($this->data['equipamento']);
        }
        
        $this->data['pagamentosParciais'] = $this->Pagamentos_parciais_model->getByOs($idOs);

        $this->load->view('os/ordemServico', $this->data);
    }

    public function formatarChave($chave) {
        if ($this->validarCPF($chave)) {
            return substr($chave, 0, 3) . '.' . substr($chave, 3, 3) . '.' . substr($chave, 6, 3) . '-' . substr($chave, 9);
        }
        elseif ($this->validarCNPJ($chave)) {
            return substr($chave, 0, 2) . '.' . substr($chave, 2, 3) . '.' . substr($chave, 5, 3) . '/' . substr($chave, 8, 4) . '-' . substr($chave, 12);
        }
        elseif (strlen($chave) === 11) {
            return '(' . substr($chave, 0, 2) . ') ' . substr($chave, 2, 5) . '-' . substr($chave, 7);
        }
        return $chave;
    }

    public function validarCPF($cpf) {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1+$/', $cpf)) {
            return false;
        }
        $soma1 = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma1 += $cpf[$i] * (10 - $i);
        }
        $resto1 = $soma1 % 11;
        $dv1 = ($resto1 < 2) ? 0 : 11 - $resto1;
        if ($dv1 != $cpf[9]) {
            return false;
        }
        $soma2 = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma2 += $cpf[$i] * (11 - $i);
        }
        $resto2 = $soma2 % 11;
        $dv2 = ($resto2 < 2) ? 0 : 11 - $resto2;

        return $dv2 == $cpf[10];
    }

    public function validarCNPJ($cnpj) {
        $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
        if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1+$/', $cnpj)) {
            return false;
        }
        $soma1 = 0;
        for ($i = 0, $pos = 5; $i < 12; $i++, $pos--) {
            $pos = ($pos < 2) ? 9 : $pos;
            $soma1 += $cnpj[$i] * $pos;
        }
        $dv1 = ($soma1 % 11 < 2) ? 0 : 11 - ($soma1 % 11);
        if ($dv1 != $cnpj[12]) {
            return false;
        }
        $soma2 = 0;
        for ($i = 0, $pos = 6; $i < 13; $i++, $pos--) {
            $pos = ($pos < 2) ? 9 : $pos;
            $soma2 += $cnpj[$i] * $pos;
        }
        $dv2 = ($soma2 % 11 < 2) ? 0 : 11 - ($soma2 % 11);

        return $dv2 == $cnpj[13];
    }
    
    function decodeHashOs(string $hash): int
    {
        $key = $_ENV['API_JWT_KEY'];
        $decrypted = base_convert($hash, 36, 10) ^ crc32($key);
        return $decrypted;
    }
}