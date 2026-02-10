<?php

namespace common\components\multilingual\db;

use yii\db\ActiveQuery;

/**
 * Class MultilingualQuery
 */
class MultilingualQuery extends ActiveQuery
{
    use MultilingualTrait;
}