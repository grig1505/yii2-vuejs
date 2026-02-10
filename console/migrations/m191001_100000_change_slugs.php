<?php

use yii\db\Migration;

class m191001_100000_change_slugs extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->update('{{%page}}', ['slug' => 'exhibition-calendar'], ['slug' => 'scientific-and-technical-center']);
        $this->update('{{%page}}', ['slug' => 'technical-center'], ['slug' => 'jobs']);
    }

    public function down()
    {
        $this->update('{{%page}}', ['slug' => 'scientific-and-technical-center'], ['slug' => 'exhibition-calendar']);
        $this->update('{{%page}}', ['slug' => 'jobs'], ['slug' => 'technical-center']);
    }
    
}
