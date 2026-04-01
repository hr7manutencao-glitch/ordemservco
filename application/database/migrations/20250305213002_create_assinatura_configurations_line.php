<?php

class Migration_create_assinatura_configurations_line extends CI_Migration
{
    public function up()
    {
        $sql = "INSERT INTO `configuracoes` (`config`, `valor`) VALUES ('usar_assinatura', '1')";
        $this->db->query($sql);
        $sql = "INSERT INTO `configuracoes` (`config`, `valor`) VALUES ('status_assinatura', 'Aprovado')";
        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query("DELETE FROM `configuracoes` WHERE `configuracoes`.`config` = 'usar_assinatura'");
        $this->db->query("DELETE FROM `configuracoes` WHERE `configuracoes`.`config` = 'status_assinatura'");
    }
}
