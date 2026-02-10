<?php

namespace api\modules\v1\forms;

use api\modules\v1\models\User;
use common\validators\CodeValidator;
use common\validators\PhoneValidator;
use yii\base\Model;
use Yii;

/**
 * Class UserForm
 * @property integer $user_id
 * @property string $phone
 * @property string $code
 */
class UserForm extends Model
{
    public $user_id;
    public $user;
    public $email;
    public $password;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', function ($attribute, $params, $validator) {
                $user = User::findOne([
                    'email' => $this->{$attribute},
                ]);
                if (!isset($user)) {
                    $validator->addError($this, $attribute, Yii::t('api', 'Email is invalid.'));
                } else {
                    $this->user = $user;
                }
            }],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->user;
            try {
                if (!$user || !$user->validatePassword($this->password)) {
                    $this->addError($attribute, Yii::t('api', 'Incorrect email or password.'));
                }
            } catch (yii\base\InvalidParamException $e) {
                $this->addError($attribute, Yii::t('api', 'Incorrect email or password.'));
            }
        }
    }
}
