<?php

namespace api\modules\v1\forms;

use api\modules\v1\models\User;
use yii\base\Model;
use Yii;

/**
 * Class UserPost
 */
class UserPost extends Model
{
    public $company;
    public $city;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['company', 'city'], 'safe'],
            [['city'], 'required'],
        ];
    }
}
