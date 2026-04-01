<?php

class Migration_add_pagamento_parcial_column_on_lancamentos_table extends CI_Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `lancamentos` ADD COLUMN `pagamento_parcial` DECIMAL(10, 2) NULL DEFAULT 0 AFTER `tipo_desconto`;");
    }

    public function down()
    {
        $this->dbforge->drop_column('lancamentos', 'pagamento_parcial');
    }
}
