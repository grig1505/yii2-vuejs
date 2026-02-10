<?php

namespace api\modules\v1\models;

use Yii;

class ProductVeryShort extends \common\models\Product
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'product_id',
            'title' => 'name',
            'image' => 'image',
            'formula' => 'formula',
            'casNumber' => 'cas_number'
        ];
    }
}