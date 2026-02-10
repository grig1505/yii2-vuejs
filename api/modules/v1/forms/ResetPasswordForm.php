<?php
namespace api\modules\v1\forms;

use Yii;
use yii\base\InvalidParamException;
use api\modules\v1\models\User;

/**
 * Password reset form
 */
class ResetPasswordForm extends \yii\base\Model
{
    public $password;

    /**
     * @var \common\models\User
     */
    private $_user;

    /**
     * Creates a form model given a token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct($token, $password, $config = [])
    {
        if (empty($password) || !is_string($password)) {
            throw new InvalidParamException('Password cannot be blank.');
        }
        if (empty($token) || !is_string($token)) {
            throw new InvalidParamException('Password reset token cannot be blank.');
        }
        $this->password = $password;
        $this->_user = User::findByPasswordResetToken($token);
        if (!$this->_user) {
            throw new InvalidParamException('Wrong password reset token.');
        }
        parent::__construct($config);
    }

    /**
     * Resets token.
     *
     * @return bool if token was reset.
     */
    public function resetToken()
    {
        $user = $this->_user;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->removePasswordResetToken();
        return $user->save(false);
    }
}
