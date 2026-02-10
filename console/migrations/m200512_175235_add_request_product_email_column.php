<?php

use yii\db\Migration;

/**
 * Class m200512_175235_add_request_product_email_column
 */
class m200512_175235_add_request_product_email_column extends Migration
{
	/**
	 * {@inheritdoc}
	 */
	public function safeUp()
	{
		$this->addColumn('request_product', 'email', $this->string()->defaultValue('null'));
	}

	/**
	 * {@inheritdoc}
	 */
	public function safeDown()
	{
		$this->dropColumn('request_product', 'email');
	}
}
