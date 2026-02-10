<?php

namespace console\controllers;

use common\models\User;
use Yii;
use yii\console\Controller;

/**
 * This is the command line tool for admins.
 *
 * You can use this command to create new realm admin:
 *
 * ```
 * $ ./yii admin/create
 * ```
 */
class AdminController extends Controller
{
    /**
     * Create admin user
     */
    public function actionCreate()
    {
        $email = $this->prompt('E-mail:');
        $password = $this->prompt('Password:');
        $admin = new User();
        $admin->email = $email;
        $admin->name = "Admin";
        $admin->group = User::ROLE_ADMIN;
        $admin->password_hash = Yii::$app->security->generatePasswordHash($password);
        $admin->status = User::STATUS_ACTIVE;
        $admin->auth_key = Yii::$app->security->generateRandomString();
        if ($admin->save()) {
        } else {
            print_r($admin->getErrors());
        }
    }
}
