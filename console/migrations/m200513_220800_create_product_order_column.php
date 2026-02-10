<?php

use yii\db\Migration;

/**
 * Class m200513_220800_create_product_order_column
 */
class m200513_220800_create_product_order_column extends Migration
{
	/**
	 * {@inheritdoc}
	 */
	public function safeUp()
	{
		$this->addColumn('product', 'order', $this->integer()->notNull()->defaultValue(0));
	}

	/**
	 * {@inheritdoc}
	 */
	public function safeDown()
	{
		$this->dropColumn('product', 'order');
	}
}
