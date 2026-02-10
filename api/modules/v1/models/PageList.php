<?php

namespace api\modules\v1\models;

use Yii;

class PageList extends \common\models\Page
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'slug',
            'title',
        ];
    }
}