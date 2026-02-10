<?php

namespace api\modules\v1\models;

use Yii;

class BlockShort extends \common\models\Block
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'block_id',
            'title',
            'href',
            'sort'
        ];
    }
}