<?php

use yii\db\Migration;

/**
 * Class m200513_215344_add_category_order_column
 */
class m200513_215344_add_category_order_column extends Migration
{
	/**
	 * {@inheritdoc}
	 */
	public function safeUp()
	{
		$this->addColumn('category', 'order', $this->integer()->notNull()->defaultValue(0));
	}

	/**
	 * {@inheritdoc}
	 */
	public function safeDown()
	{
		$this->dropColumn('category', 'order');
	}
}
