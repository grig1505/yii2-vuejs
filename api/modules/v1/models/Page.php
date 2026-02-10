<?php

namespace api\modules\v1\models;

use Yii;

class Page extends \common\models\Page
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'title',
            'content',
        ];
    }
}