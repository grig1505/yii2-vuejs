<?php

namespace api\modules\v1\models;

use Yii;

class UserFull extends \common\models\User
{
    public function setData($password)
    {
        $this->group = User::ROLE_USER;
        $this->type = User::TYPE_NORMAL;
        $this->status = User::STATUS_CREATED;
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
}
