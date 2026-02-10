<?php

use yii\db\Migration;

/**
 * Class m210121_125902_create_news_lang_meta_column
 */
class m210121_125902_create_news_lang_meta_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%news_lang}}', 'meta', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%news_lang}}', 'meta');
    }
}