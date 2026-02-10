<?php
namespace api\modules\v1\models;
use Yii;
class ProductShort extends \common\models\Product
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'product_id',
            'title' => 'name',
            'type' => function () { return 'product'; },
        ];
    }
}