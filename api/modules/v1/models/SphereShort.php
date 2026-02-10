<?php

namespace api\modules\v1\models;

use Yii;

class SphereShort extends \common\models\Sphere
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'sphere_id',
            'title' => 'name',
            'description',
            'type' => function () { return 'sphere'; },
        ];
    }
}