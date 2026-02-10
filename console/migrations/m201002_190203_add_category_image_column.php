<?php

use yii\db\Migration;

/**
 * Class m201002_190203_add_category_image_column
 */
class m201002_190203_add_category_image_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%category}}', 'image', $this->string()->defaultValue(''));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%category}}', 'image');
    }
}
