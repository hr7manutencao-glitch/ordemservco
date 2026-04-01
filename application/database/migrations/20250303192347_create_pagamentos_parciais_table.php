<?php

class Migration_create_pagamentos_parciais_table extends CI_Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE `pagamentos_parciais` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `os_id` int(11) NOT NULL,
            `clientes_id` int(11) DEFAULT NULL,
            `lancamentos_id` int(11) DEFAULT NULL,
            `usuarios_id` int(11) DEFAULT NULL,
            `descricao` varchar(255) DEFAULT NULL,
            `nome_pagante` varchar(255) DEFAULT NULL,
            `data_pagamento` datetime DEFAULT NULL,
            `valor` double(10,2) NOT NULL DEFAULT 0.00,
            `forma_pgto` varchar(100) DEFAULT NULL,
            `anexo` varchar(250) DEFAULT NULL,
            `status` tinyint(1) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `os_id` (`os_id`),
            KEY `lancamentos_id` (`lancamentos_id`),
            KEY `cliente_id` (`clientes_id`),
            CONSTRAINT `pagamentos_parciais_ibfk_1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`),
            CONSTRAINT `pagamentos_parciais_ibfk_2` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`),
            CONSTRAINT `pagamentos_parciais_ibfk_3` FOREIGN KEY (`lancamentos_id`) REFERENCES `lancamentos` (`idLancamentos`)
            ) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4;
        ");
    }

    public function down()
    {
        $this->dbforge->drop_table('pagamentos_parciais');
    }
}
