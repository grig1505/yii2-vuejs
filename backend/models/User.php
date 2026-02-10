<?php

namespace backend\models;

use Yii;
use yii\web\ServerErrorHttpException;

class User extends \common\models\User
{
    public $new_password;

    public function rules()
    {
        $rules = parent::rules();

        if ($this->scenario == 'create') {
            foreach ($rules as $rule_id => $r) {
                if (is_array($r[0])) {
                    foreach ($r[0] as $k => $v) {
                        if ($v == "password_hash" || $v == "auth_key") {
                            unset($rules[$rule_id][0][$k]);
                        }
                    }
                }
            }
        }

        return array_merge($rules, [
            ['name', 'string', 'min' => 2, 'max' => 255],
            ['new_password', 'string', 'min' => 6, 'max' => 72],
            ['new_password', 'match', 'pattern' => '/^[\S]+$/u'],
            ['new_password', 'required', 'on' => 'create'],
        ]);
    }

    /**
     * @param bool $insert
     * @return bool
     * @throws ServerErrorHttpException
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if (!empty($this->new_password)) {
            $this->password_hash = Yii::$app->security->generatePasswordHash($this->new_password);
        }
        if (empty($this->auth_key)) {
            $this->auth_key = Yii::$app->security->generateRandomString();
        }
        return true;
    }
}
