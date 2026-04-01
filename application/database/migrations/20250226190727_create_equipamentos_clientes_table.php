<?php

class Migration_create_equipamentos_clientes_table extends CI_Migration
{
    public function up()
    {
        $this->db->query('CREATE TABLE IF NOT EXISTS `equipamentos_clientes` (
            `idEquipamentos_clientes` int(11) NOT NULL AUTO_INCREMENT,
            `equipamento_id` int(11) NOT NULL,
            `cliente_id` int(11) NOT NULL,
            PRIMARY KEY (`idEquipamentos_clientes`),
            KEY `cliente_id` (`cliente_id`),
            KEY `equipamento_id` (`equipamento_id`),
            CONSTRAINT `equipamentos_clientes_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`idClientes`),
            CONSTRAINT `equipamentos_clientes_ibfk_2` FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`idEquipamentos`)
            ) ENGINE=InnoDB 
            DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
        ');

        $this->db->query('ALTER TABLE `equipamentos`
            DROP FOREIGN KEY `fk_equipanentos_clientes1`,
            DROP FOREIGN KEY `fk_equipanentos_marcas1`;
        ');

        $this->db->query('ALTER TABLE `equipamentos`
            DROP INDEX `fk_equipanentos_clientes1_idx`,
            DROP INDEX `fk_equipanentos_marcas1_idx`;
        ');

        $this->db->query('ALTER TABLE `equipamentos`
            MODIFY COLUMN `equipamento` VARCHAR(255) NOT NULL,
            MODIFY COLUMN `num_serie`   VARCHAR(255) DEFAULT NULL,
            MODIFY COLUMN `modelo`      VARCHAR(255) DEFAULT NULL,
            MODIFY COLUMN `cor`         VARCHAR(255) DEFAULT NULL,
            MODIFY COLUMN `descricao`   TEXT DEFAULT NULL;
        ');

        $this->db->query('ALTER TABLE `equipamentos`
            DROP COLUMN `tensao`,
            DROP COLUMN `potencia`,
            DROP COLUMN `voltagem`,
            DROP COLUMN `data_fabricacao`,
            DROP COLUMN `marcas_id`,
            DROP COLUMN `clientes_id`;
        ');

        $this->db->query('ALTER TABLE `equipamentos`
            ADD COLUMN `marca` VARCHAR(255) DEFAULT NULL AFTER `num_serie`,
            ADD COLUMN `patrimonio` VARCHAR(255) DEFAULT NULL AFTER `cor`;
        ');
    }

    public function down()
    {
        $this->dbforge->drop_table('equipamentos_clientes');
    }
}
