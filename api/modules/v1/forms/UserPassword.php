<?php

namespace api\modules\v1\forms;

use api\modules\v1\models\User;
use yii\base\Model;
use Yii;

/**
 * Class UserPassword
 */
class UserPassword extends Model
{
    public $oldPassword;
    public $newPassword;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['oldPassword', 'newPassword'], 'required'],
            ['newPassword', 'string', 'min' => 6, 'max' => 72],
            ['newPassword', 'match', 'pattern' => '/^[\S]+$/u'],
        ];
    }
}
