<?php

use yii\db\Migration;

/**
 * Class m200810_172744_add_request_product_office_column
 */
class m200810_172744_add_request_product_office_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('request_product', 'office', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200810_172744_add_request_product_office_column cannot be reverted.\n";

        return false;
    }
}
