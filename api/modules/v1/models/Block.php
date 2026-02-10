<?php

namespace api\modules\v1\models;

use Yii;

class Block extends \common\models\Block
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'title',
            'subtitle',
            'sectitle',
            'href',
            'hrefpdf',
            'block_id'
        ];
    }
}