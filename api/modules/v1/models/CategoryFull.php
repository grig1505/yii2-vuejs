<?php

namespace api\modules\v1\models;

use Yii;

class CategoryFull extends \common\models\Category
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'category_id',
            'parent_id',
            'name',
            'description',
        ];
    }
}