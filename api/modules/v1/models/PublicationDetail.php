<?php

namespace api\modules\v1\models;

use Carbon\Carbon;

class PublicationDetail extends \common\models\Publication
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'publication_id',
            'title',
            'content',
            'date' => function (self $model) {
                return Carbon::createFromTimestamp($model->created_at)->format("d.m.Y");
            },
        ];
    }
}
