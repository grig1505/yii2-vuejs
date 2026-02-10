<?php

use yii\db\Migration;

/**
 * Class m200513_220119_add_category_lang_meta_description_column
 */
class m200513_220119_add_category_lang_meta_description_column extends Migration
{
	/**
	 * {@inheritdoc}
	 */
	public function safeUp()
	{
		$this->addColumn('category_lang', 'meta_description', $this->string(750)->defaultValue(null));
	}

	/**
	 * {@inheritdoc}
	 */
	public function safeDown()
	{
		$this->dropColumn('category_lang', 'meta_description');
	}
}
