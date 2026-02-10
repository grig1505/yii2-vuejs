<?php

namespace api\modules\v1\models;

use Carbon\Carbon;

class NewsDetail extends \common\models\News
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'news_id',
            'title',
            'content',
            'date' => function (self $model) {
                return Carbon::createFromTimestamp($model->created_at)->format("d.m.Y");
            },
            'meta',
        ];
    }
}
