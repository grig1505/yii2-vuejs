<?php

use yii\db\Migration;

class m190408_100000_import extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('import', [
            'import_id' => $this->primaryKey()->unsigned(),
            'status' => $this->integer()->unsigned()->notNull(),
            'status_text' => $this->text(),
            'filename' => $this->string(),
            'created_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'updated_at' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'started_at' => $this->integer()->unsigned()->null()->defaultValue(null),
            'completed_at' => $this->integer()->unsigned()->null()->defaultValue(null),
        ], $tableOptions);
        $this->createIndex('import-status', 'import', 'status');

        $this->createTable('{{%product}}', [
            'product_id' => $this->primaryKey(),
            'original_id' => $this->string(300)->notNull()->defaultValue(''),
            'name' => $this->string()->notNull()->defaultValue(''),
            'description' => $this->text(''),
            'meta_description' => $this->text(''),
            'image' => $this->string(300)->notNull()->defaultValue(''),
            'formula' => $this->string(150)->notNull()->defaultValue(''),
            'cas_number' => $this->string(150)->notNull()->defaultValue(''),
            'manufacturer' => $this->string(250)->notNull()->defaultValue(''),
            'package_json' => $this->string(500)->notNull()->defaultValue(''),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
            'updated_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);
        $this->createIndex('idx-product-original_id', '{{%product}}', 'original_id');
        
        $this->createTable('{{%product_files}}', [
            'product_file_id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull()->defaultValue(''),
            'path' => $this->string(300)->notNull()->defaultValue(''),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-product-product_file_id', '{{%product_files}}', ['product_id']);
        $this->addForeignKey('fk-product_files-product', '{{%product_files}}', 'product_id', '{{%product}}', 'product_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%product_relation}}', [
            'product_link_id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'relation_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-product_relation-product_id-relation_id', '{{%product_relation}}', ['product_id', 'relation_id']);
        $this->addForeignKey('fk-product_relation-product', '{{%product_relation}}', 'product_id', '{{%product}}', 'product_id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-product_relation-relation', '{{%product_relation}}', 'relation_id', '{{%product}}', 'product_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%product_category}}', [
            'product_category_id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-product_category-product_id-category_id', '{{%product_category}}', ['product_id', 'category_id']);
        $this->addForeignKey('fk-product_category-product', '{{%product_category}}', 'product_id', '{{%product}}', 'product_id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-product_category-category', '{{%product_category}}', 'category_id', '{{%category}}', 'category_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%sphere}}', [
            'sphere_id' => $this->primaryKey(),
            'parent_id' => $this->integer(),
            'original_id' => $this->string(300)->notNull()->defaultValue(''),
            'level' => $this->integer(),
            'name' => $this->string()->notNull()->defaultValue(''),
            'description' => $this->text(''),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);
        $this->createIndex('idx-sphere-original_id', '{{%sphere}}', ['original_id', 'parent_id']);

        $this->createTable('{{%category_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer()->notNull(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'name' => $this->string()->notNull()->defaultValue(''),
            'description' => $this->text(''),
        ], $tableOptions);

        $this->createIndex('idx-category_lang-owner_id', '{{%category_lang}}', 'owner_id');
        $this->addForeignKey('fk-category_lang-owner', '{{%category_lang}}', 'owner_id', '{{%category}}', 'category_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%sphere_lang}}', [
            'id' => $this->primaryKey()->unsigned(),
            'owner_id' => $this->integer(),
            'language' => $this->string(6)->notNull()->defaultValue(''),
            'name' => $this->string()->notNull()->defaultValue(''),
            'description' => $this->text(''),
        ], $tableOptions);

        $this->createIndex('idx-sphere_lang-owner_id', '{{%sphere_lang}}', 'owner_id');
        $this->addForeignKey('fk-sphere_lang-owner', '{{%sphere_lang}}', 'owner_id', '{{%sphere}}', 'sphere_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%product_sphere}}', [
            'product_sphere_id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'sphere_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull()->defaultValue(0),
        ], $tableOptions);

        $this->createIndex('idx-product_sphere-product_id-sphere_id', '{{%product_sphere}}', ['product_id', 'sphere_id']);
        $this->addForeignKey('fk-product_sphere-product', '{{%product_sphere}}', 'product_id', '{{%product}}', 'product_id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-product_sphere-sphere', '{{%product_sphere}}', 'sphere_id', '{{%sphere}}', 'sphere_id', 'CASCADE', 'CASCADE');
        $this->addColumn('{{%category}}', 'level', $this->integer()->after('original_id'));
        $this->addColumn('{{%category}}', 'description', $this->text('')->after('name'));
    }

    public function down()
    {
        $this->dropColumn('{{%category}}', 'description');
        $this->dropColumn('{{%category}}', 'level');
        $this->dropTable('{{%product_sphere}}');
        $this->dropTable('{{%sphere_lang}}');
        $this->dropTable('{{%category_lang}}');
        $this->dropTable('{{%sphere}}');
        $this->dropTable('{{%product_category}}');
        $this->dropTable('{{%product_relation}}');
        $this->dropTable('{{%product_files}}');
        $this->dropTable('{{%product}}');
        $this->dropTable('{{%import}}');
    }
    
}
