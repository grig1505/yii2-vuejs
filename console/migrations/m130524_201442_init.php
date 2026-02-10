<?php

use yii\db\Migration;

class m130524_201442_init extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%user}}', [
            'user_id' => $this->primaryKey(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'password_reset_token' => $this->string()->unique(),
            'email' => $this->string()->notNull()->unique(),
            'name' => $this->string(300)->notNull()->defaultValue(''),
            'phone' => $this->string(30)->notNull()->defaultValue(''),
            'company' => $this->string(300)->notNull()->defaultValue(''),
            'city' => $this->string(300)->notNull()->defaultValue(''),
            'country' => $this->integer()->notNull()->defaultValue(0),
            'group' => $this->integer()->notNull()->defaultValue(0),
            'type' => $this->smallInteger()->notNull()->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
            'updated_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);
        $this->createIndex('idx-user-phone', '{{%user}}', 'phone');

        $this->createTable('{{%category}}', [
            'category_id' => $this->primaryKey(),
            'parent_id' => $this->integer(),
            'original_id' => $this->string(300)->notNull()->defaultValue(''),
            'name' => $this->string()->notNull()->defaultValue(''),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
            'updated_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);
        $this->createIndex('idx-category-original_id', '{{%category}}', 'original_id');

        $this->createTable('{{%user_category}}', [
            'user_category_id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'manager_id' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-user_category-user_id-category_id', '{{%user_category}}', ['user_id', 'category_id']);
        $this->createIndex('idx-user_category-manager_id-category_id', '{{%user_category}}', ['manager_id', 'category_id']);
        $this->addForeignKey('fk-user_category-category', '{{%user_category}}', 'category_id', '{{%category}}', 'category_id', 'CASCADE', 'CASCADE');
    }

    public function down()
    {
        $this->dropTable('{{%user_category}}');
        $this->dropTable('{{%category}}');
        $this->dropTable('{{%user}}');
    }
}
