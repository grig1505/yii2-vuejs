<?php

use yii\db\Migration;

/**
 * Class m210121_124759_create_news_meta_column
 */
class m210121_124759_create_news_meta_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%news}}', 'meta', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%news}}', 'meta');
    }
}
