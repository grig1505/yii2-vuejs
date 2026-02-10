<?php
namespace backend\models;

use Yii;

class LoginForm extends \common\models\LoginForm
{
    public function rules()
    {
        return [
            // username and password are both required
            [['email', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
            ['email', 'validateAdmin'],
        ];
    }

    public function validateAdmin($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !($user->group === $user::ROLE_ADMIN || ($user->group === $user::ROLE_MANAGER))) {
                $this->addError($attribute, Yii::t('backend', 'User does not have enough permissions to login!'));
            }
        }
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
            $user = $this->getUser();
            try {
                if (!$user || !$user->validatePassword($this->password)) {
                    $this->addError($attribute, Yii::t('backend', 'Incorrect email or password.'));
                }
            } catch (yii\base\InvalidParamException $e) {
                $this->addError($attribute, Yii::t('backend', 'Incorrect email or password.'));
            }
        }
    }

	public function attributeLabels()
	{
		return [
			'rememberMe' => Yii::t('backend', 'Remember Me'),
			'password' => Yii::t('backend', 'Password'),
		];
	}

}
