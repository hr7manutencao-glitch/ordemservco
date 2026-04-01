<?php

class Migration_add_assinaturaImg_column_on_usuarios_table extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_column('usuarios', [
            'assinaturaImg' => [
                'type' => 'LONGTEXT',
                'null' => true,
                'default' => null,
            ]
        ]);
    }

    public function down()
    {
        $this->dbforge->drop_column('usuarios', 'assinaturaImg');
    }
}
