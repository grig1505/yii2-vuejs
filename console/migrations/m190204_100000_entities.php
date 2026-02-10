<?php

use yii\db\Migration;

class m190204_100000_entities extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%request}}', [
            'request_id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->defaultValue(0),
            'name' => $this->string(300)->notNull()->defaultValue(''),
            'email' => $this->string()->notNull(),
            'phone' => $this->string(30)->notNull()->defaultValue(''),
            'city' => $this->string(300)->notNull()->defaultValue(''),
            'country' => $this->integer()->notNull()->defaultValue(0),
            'company' => $this->string(300)->notNull()->defaultValue(''),
            'position' => $this->string(100)->notNull()->defaultValue(''),
            'type' => $this->smallInteger()->notNull()->defaultValue(0),
            'description' => $this->text(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'email_confirmed' => $this->boolean()->notNull()->defaultValue(0),
            'category_id' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);
        $this->createIndex('idx-request-user', '{{%request}}', 'user_id');
        $this->createIndex('idx-request-category', '{{%request}}', 'category_id');

        $this->createTable('{{%block}}', [
            'block_id' => $this->primaryKey()->unsigned(),
            'type' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'title' => $this->string()->notNull()->defaultValue(''),
            'subtitle' => $this->string()->notNull()->defaultValue(''),
            'href' => $this->string()->notNull()->defaultValue(''),
            'sort' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createTable('{{%block_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->unsigned()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'title' => $this->string()->notNull()->defaultValue(''),
            'subtitle' => $this->string()->notNull()->defaultValue(''),
            'href' => $this->string()->notNull()->defaultValue(''),
        ], $tableOptions);

        $this->createIndex('idx-block_lang-owner_id', '{{%block_lang}}', 'owner_id');
        $this->addForeignKey('fk-block_lang-owner', '{{%block_lang}}', 'owner_id', '{{%block}}', 'block_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%news}}', [
            'news_id' => $this->primaryKey()->unsigned(),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createTable('{{%news_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->unsigned()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-news_lang-owner_id', '{{%news_lang}}', 'owner_id');
        $this->addForeignKey('fk-news_lang-owner', '{{%news_lang}}', 'owner_id', '{{%news}}', 'news_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%publication}}', [
            'publication_id' => $this->primaryKey()->unsigned(),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createTable('{{%publication_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->unsigned()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-publication_lang-owner_id', '{{%publication_lang}}', 'owner_id');
        $this->addForeignKey('fk-publication_lang-owner', '{{%publication_lang}}', 'owner_id', '{{%publication}}', 'publication_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%page}}', [
            'page_id' => $this->primaryKey()->unsigned(),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
            'slug' => $this->string()->defaultValue(''),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createTable('{{%page_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->unsigned()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'title' => $this->string()->notNull()->defaultValue(''),
            'content' => $this->text(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-page_lang-owner_id', '{{%page_lang}}', 'owner_id');
        $this->addForeignKey('fk-page_lang-owner', '{{%page_lang}}', 'owner_id', '{{%page}}', 'page_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%contact}}', [
            'contact_id' => $this->primaryKey()->unsigned(),
            'title' => $this->string()->notNull()->defaultValue(''),
            'city' => $this->string(300)->notNull()->defaultValue(''),
            'address' => $this->string()->notNull()->defaultValue(''),
            'latitude' => 'float(10, 8) NOT NULL DEFAULT 0',
            'longitude' => 'float(11, 8) NOT NULL DEFAULT 0',
            'phone' => $this->string(30)->notNull()->defaultValue(''),
            'additional_number' => $this->string(10)->defaultValue(''),
            'fax' => $this->string(30)->notNull()->defaultValue(''),
            'email' => $this->string(50)->notNull()->defaultValue(''),
            'direction' => $this->string()->defaultValue(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createTable('{{%contact_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->unsigned()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'title' => $this->string()->notNull()->defaultValue(''),
            'city' => $this->string(300)->notNull()->defaultValue(''),
            'address' => $this->string()->notNull()->defaultValue(''),
            'latitude' => 'float(10, 8) NOT NULL DEFAULT 0',
            'longitude' => 'float(11, 8) NOT NULL DEFAULT 0',
            'phone' => $this->string(30)->notNull()->defaultValue(''),
            'additional_number' => $this->string(10)->defaultValue(''),
            'fax' => $this->string(30)->notNull()->defaultValue(''),
            'email' => $this->string(50)->notNull()->defaultValue(''),
            'active' => $this->smallInteger()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-contact_lang-owner_id', '{{%contact_lang}}', 'owner_id');
        $this->addForeignKey('fk-contact_lang-owner', '{{%contact_lang}}', 'owner_id', '{{%contact}}', 'contact_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%session}}', [
            'token' => $this->string(50)->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
            'deleted_at' => $this->integer(),
        ], $tableOptions);

        $this->addPrimaryKey('pk-session-primary', '{{%session}}', 'token');
        $this->createIndex('idx-session-user-id', '{{%session}}', 'user_id');
        $this->addForeignKey('fk-session-user', '{{%session}}', 'user_id', '{{%user}}', 'user_id', 'CASCADE', 'CASCADE');

        $this->addColumn('{{%user}}', 'confirm_token', $this->string()->unique());
        $this->addColumn('{{%user}}', 'position', $this->string());
        $this->addColumn('{{%user}}', 'lang', $this->string(2)->notNull()->defaultValue('ru')->after('position'));
        $this->addColumn('{{%user}}', 'additional_number', $this->string(10)->after('phone'));
    }

    public function down()
    {
        $this->dropTable('{{%request}}');
        $this->dropTable('{{%block_lang}}');
        $this->dropTable('{{%block}}');
        $this->dropTable('{{%news_lang}}');
        $this->dropTable('{{%news}}');
        $this->dropTable('{{%publication_lang}}');
        $this->dropTable('{{%publication}}');
        $this->dropTable('{{%page_lang}}');
        $this->dropTable('{{%page}}');
        $this->dropTable('{{%contact_lang}}');
        $this->dropTable('{{%contact}}');
        $this->dropTable('{{%session}}');
        $this->dropColumn('{{%user}}', 'confirm_token');
        $this->dropColumn('{{%user}}', 'position');
        $this->dropColumn('{{%user}}', 'lang');
        $this->dropColumn('{{%user}}', 'additional_number');
    }
}
