<?php

namespace api\modules\v1\models;

use Yii;

class CategoryShort extends \common\models\Category
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'category_id',
            'title' => 'name',
            'description',
            'type' => function () { return 'category'; },
        ];
    }
}