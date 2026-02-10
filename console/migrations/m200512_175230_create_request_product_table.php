<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%request_product}}`.
 */
class m200512_175230_create_request_product_table extends Migration
{
	/**
	 * {@inheritdoc}
	 */
	public function safeUp()
	{
		$this->createTable('{{%request_product}}', [
			'request_id'     => $this->primaryKey(),
			'user_id'        => $this->integer()->defaultValue(null),
			'name'           => $this->string(250)->notNull(),
			'subject'        => $this->string(500)->defaultValue(null),
			'company'        => $this->string(250)->notNull(),
			'city'           => $this->string(250)->defaultValue(null),
			'phone'          => $this->string(50)->notNull(),
			'description'    => $this->text()->defaultValue(null),
			'category_id'    => $this->integer()->defaultValue(null),
			'departament_id' => $this->integer()->defaultValue(null),
			'product_id'     => $this->integer()->defaultValue(null),
			'status'         => $this->smallInteger()->defaultValue(null),
			'created_at'     => $this->dateTime()->notNull()->defaultExpression('NOW()'),
		]);
	}

	/**
	 * {@inheritdoc}
	 */
	public function safeDown()
	{
		$this->dropTable('{{%request_product}}');
	}
}
