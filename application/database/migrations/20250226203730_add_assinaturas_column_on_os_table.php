<?php

class Migration_add_assinaturas_column_on_os_table extends CI_Migration
{
    public function up()
    {
        $this->db->query("
            ALTER TABLE `os`
            ADD COLUMN `assClienteImg` LONGTEXT NULL,
            ADD COLUMN `assClienteIp` VARCHAR(20) NULL DEFAULT NULL,
            ADD COLUMN `assClienteData` DATETIME NULL DEFAULT NULL,
            ADD COLUMN `assTecnicoImg` LONGTEXT NULL,
            ADD COLUMN `assTecnicoIp` VARCHAR(20) NULL DEFAULT NULL,
            ADD COLUMN `assTecnicoData` DATETIME NULL DEFAULT NULL,
            ADD COLUMN `totalParcial` DECIMAL(10,2) NOT NULL DEFAULT 0.00;
        ");
    }

    public function down()
    {
        $this->dbforge->drop_column('os', 'assClienteImg');
        $this->dbforge->drop_column('os', 'assClienteIp');
        $this->dbforge->drop_column('os', 'assClienteData');
        $this->dbforge->drop_column('os', 'assTecnicoImg');
        $this->dbforge->drop_column('os', 'assTecnicoIp');
        $this->dbforge->drop_column('os', 'assTecnicoData');
        $this->dbforge->drop_column('os', 'totalParcial');
    }
}
