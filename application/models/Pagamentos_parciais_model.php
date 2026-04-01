<?php if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Pagamentos_parciais_model extends CI_Model
{
    /**
     * author: Ramon Silva
     * email: silva018-mg@yahoo.com.br
     *
     */

    public function __construct()
    {
        parent::__construct();
    }

    public function get($table, $fields, $where = '', $perpage = 0, $start = 0, $one = false, $array = 'array')
    {
        $this->db->select($fields.', clientes.*');
        $this->db->from($table);
        $this->db->join('clientes', 'clientes.idClientes = cliente_id', 'left');
        $this->db->order_by('data_pagamento', 'asc');
        $this->db->limit($perpage, $start);
        if ($where) {
            $this->db->where($where);
        }

        $query = $this->db->get();

        $result = !$one ? $query->result() : $query->row();

        return $result;
    }

    public function getByOs($id)
    {
        $this->db->select('*');
        $this->db->from('pagamentos_parciais');
        $this->db->order_by('data_pagamento', 'asc');
        $this->db->where('os_id', $id);
        
        $query = $this->db->get();

        return $query->result();
    }

    public function getById($id)
    {
        $this->db->select('*');
        $this->db->from('pagamentos_parciais');
        $this->db->order_by('data_pagamento', 'asc');
        $this->db->where('id', $id);
        
        $query = $this->db->get();

        return $query->row();
    }

    public function add($table, $data)
    {
        $this->db->insert($table, $data);

        if ($this->db->affected_rows() == '1') {
            return true;
        }

        return false;
    }

    public function addLancamento($table, $data)
    {
        $this->db->insert($table, $data);
        if ($this->db->affected_rows() == '1') {
            return $this->db->insert_id();
        }

        return false;
    }

    public function delete($table, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->delete($table);
        if ($this->db->affected_rows() == '1') {
            return true;
        }

        return false;
    }
}
