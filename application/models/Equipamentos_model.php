<?php
if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Equipamentos_model extends CI_Model
{    
    public function __construct()
    {
        parent::__construct();
    }

    public function getAll()
    {
        $this->db->select('*');
        $this->db->from('equipamentos');
        $this->db->order_by('idEquipamentos', 'desc');
        return $this->db->get()->result();
    }
    
    public function get($table, $fields, $where = '', $perpage = 0, $start = 0, $one = false, $array = 'array')
    {
        $this->db->select($fields);
        $this->db->from($table);
        $this->db->order_by('idEquipamentos', 'desc');
        $this->db->limit($perpage, $start);
        if ($where) {
            $this->db->where($where);
        }
        
        $query = $this->db->get();
        
        $result =  !$one  ? $query->result() : $query->row();
        return $result;
    }

    public function getById($id)
    {
        $this->db->where('idEquipamentos', $id);
        $this->db->limit(1);
        return $this->db->get('equipamentos')->row();
    }

    public function getByNumSerie($numSerie, $id = '')
    {
        $this->db->where('num_serie', $numSerie);
        if ($id) {
            $this->db->where('idEquipamentos !=', $id);
        }
        $this->db->limit(1);

        return $this->db->get('equipamentos')->row() ?: false;
    }

    public function autoCompleteEquipamentoByCliente($q, $id)
    {
        $this->db->select('e.*');
        $this->db->limit(10);
        $this->db->like('e.equipamento', $q);
        $this->db->or_like('e.num_serie', $q);
	    $this->db->or_like('e.marca', $q);
	    $this->db->or_like('e.modelo', $q);
	    $this->db->or_like('idEquipamentos', $q);
        $this->db->where('equipamentos_clientes.cliente_id', $id);
        $this->db->join('equipamentos e', 'e.idEquipamentos = equipamentos_clientes.equipamento_id');
        $query = $this->db->get('equipamentos_clientes');
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $row_set[] = ['label' => $row['equipamento'] . ' | ' . $row['marca'] . ' | ' . $row['modelo'], 'id' => $row['idEquipamentos']];
            }
            echo json_encode($row_set);
        }
    }

    public function autoCompleteEquipamento($q)
    {
        $this->db->select('*');
        $this->db->limit(10);
        $this->db->like('equipamento', $q);
        $this->db->or_like('num_serie', $q);
	    $this->db->or_like('marca', $q);
	    $this->db->or_like('modelo', $q);
	    $this->db->or_like('idEquipamentos', $q);
        $query = $this->db->get('equipamentos');
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $row_set[] = ['label' => $row['equipamento'] . ' | ' . $row['marca'] . ' | ' . $row['modelo'], 'id' => $row['idEquipamentos']];
            }
            echo json_encode($row_set);
        }
    }

    public function getClientes($id = null)
    {
        $this->db->select('clientes.*');
        $this->db->from('equipamentos_clientes');
        $this->db->join('clientes', 'clientes.idClientes = equipamentos_clientes.cliente_id');
        $this->db->where('equipamento_id', $id);

        return $this->db->get()->result();
    }

    public function checkClienteVinculado($equipamento_id, $cliente_id)
    {
        $this->db->where('equipamento_id', $equipamento_id);
        $this->db->where('cliente_id', $cliente_id);

        return $this->db->get('equipamentos_clientes')->row();
    }
    
    public function add($table, $data, $returnId = false)
    {
        $this->db->insert($table, $data);
        if ($this->db->affected_rows() == '1') {
            if ($returnId == true) {
                return $this->db->insert_id($table);
            }

            return true;
        }
        
        return false;
    }
    
    public function edit($table, $data, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->update($table, $data);

        if ($this->db->affected_rows() >= 0) {
            return true;
        }
        
        return false;
    }
    
    public function delete($table, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->delete($table);
        if ($this->db->affected_rows() == '1') {
            dd($this->db->last_query());
            return true;
        }
        return false;
    }

    public function desvincularCliente($equipamento_id, $cliente_id)
    {
        $this->db->where('equipamento_id', $equipamento_id);
        $this->db->where('cliente_id', $cliente_id);
        $this->db->delete('equipamentos_clientes');
        if ($this->db->affected_rows() == '1') {
            return true;
        }
        
        return false;
    }

    public function desvincularEquipamento($equipamento_id)
    {
        $this->db->where('equipamento_id', $equipamento_id);
        $this->db->delete('equipamentos_clientes');
        if ($this->db->affected_rows() == '1') {
            return true;
        }
        
        return false;
    }
    
    public function count($table)
    {
        return $this->db->count_all($table);
    }

    public function getEquipamentos($id = null)
    {
        $this->db->select('equipamentos.*');
        $this->db->from('equipamentos_clientes');
        $this->db->where('cliente_id', $id);
        $this->db->join('equipamentos', 'equipamentos.idEquipamentos = equipamentos_clientes.equipamento_id');
    
        return $this->db->get()->result();
    }

    public function getEquipamentosByCliente($idClientes)
    {
        $this->db->select('equipamentos.*');
        $this->db->from('equipamentos_clientes');
        $this->db->where('cliente_id', $idClientes);
        $this->db->join('equipamentos', 'equipamentos.idEquipamentos = equipamentos_clientes.equipamento_id');
    
        return $this->db->get()->result();
    }

    public function checkEquipamentoVinculado($equipamento_id, $cliente_id)
    {
        $this->db->where('equipamento_id', $equipamento_id);
        $this->db->where('cliente_id', $cliente_id);

        return $this->db->get('equipamentos_clientes')->row();
    }

    public function addEquipamentoOs(int $idOs, array $arrEquipamentos, array $arrDefeitoEquip, array $arrChecklist)
    {
        foreach($arrEquipamentos as $equipamento) {
            $data = [
                "defeito_declarado" => $arrDefeitoEquip[$equipamento],
                "equipamentos_id" => $equipamento,
                "os_id" => $idOs,
                "checklists_id" => $arrChecklist[$equipamento]
            ];

            $this->db->insert("equipamentos_os", $data);
        }
    }

    public function getEquipamentosByOS(int $idOs)
    {
        $this->db->select('*');
        $this->db->from('equipamentos_os');
        $this->db->where('os_id', $idOs);
        $result = $this->db->get()->result();
        
        $return = [];
        if (count($result) > 0) {
            foreach($result as $equip) {
                $return[$equip->equipamentos_id] = $equip;
            }
        }

        return count($return) > 0 ? $return : []; 
    }

    public function deleteEquipamentosOs(int $idOs)
    {
        $this->db->where('os_id', $idOs);
        $this->db->delete('equipamentos_os');
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        
        return false;
    }

    public function getOsByEquipamento(int $idEquipamento)
    {
        $this->db->select('os.*');
        $this->db->from('equipamentos_os');
        $this->db->where('equipamentos_id', $idEquipamento);
        $this->db->join('os', 'os.idOs = equipamentos_os.os_id');
    
        return $this->db->get()->result();
    }
}

