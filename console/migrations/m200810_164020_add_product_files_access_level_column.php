<?php

use yii\db\Migration;

/**
 * Class m200810_164020_add_product_files_access_level_column
 */
class m200810_164020_add_product_files_access_level_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product_files', 'access_level', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200810_164020_add_product_files_access_level_column cannot be reverted.\n";

        return false;
    }
}
