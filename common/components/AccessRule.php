<?php 
namespace common\components;
use Yii;

class AccessRule extends \yii\filters\AccessRule {
    /**
     * @inheritdoc
     */
    protected function matchRole($user)
    {
        if (empty($this->roles)) {
            return true;
        }
        foreach ($this->roles as $role) {
            if ($role === '?') {
                if ($user->getIsGuest()) {
                    return true;
                }
            } elseif ($role === '@') {
                if (!$user->getIsGuest()) {
                    return true;
                }
            // Check if the user is logged in, and the roles match
            } elseif (!$user->getIsGuest() && $role === Yii::$app->user->identity->group) {
                return true;
            }
        }
        return false;
    }
}

//$this->checkAccess();
/*
	public function checkAccess()
	{
		if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN)) {
			throw new ForbiddenHttpException(Yii::t('backend', 'Access denied'));
		}
	}
*/