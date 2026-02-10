<?php

use yii\db\Migration;

/**
 * Class m201217_223836_alter_formula_product_table
 */
class m201217_223836_alter_formula_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('product', 'formula', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201217_223836_alter_formula_product_table cannot be reverted.\n";

        return false;
    }
}
