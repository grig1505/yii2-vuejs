<?php

use yii\db\Migration;

class m190820_100000_softdelete extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->addColumn('{{%category}}', 'deleted_at', $this->integer()->after('created_at'));
        $this->addColumn('{{%sphere}}', 'deleted_at', $this->integer()->after('created_at'));
        $this->addColumn('{{%product}}', 'deleted_at', $this->integer()->after('created_at'));
    }

    public function down()
    {
        $this->dropColumn('{{%product}}', 'deleted_at');
        $this->dropColumn('{{%sphere}}', 'deleted_at');
        $this->dropColumn('{{%category}}', 'deleted_at');
    }
    
}
