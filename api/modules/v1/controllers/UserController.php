<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\forms\PasswordResetRequestForm;
use api\modules\v1\forms\ResetPasswordForm;
use api\modules\v1\forms\UserForm;
use api\modules\v1\forms\UserPassword;
use api\modules\v1\forms\UserPost;
use api\modules\v1\forms\UserRegistration;
use api\modules\v1\models\Request;
use api\modules\v1\models\Session;
use api\modules\v1\models\User;
use api\modules\v1\models\UserFull;
use common\models\UserCategory;
use Yii;
use yii\base\InvalidParamException;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class UserController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['auth', 'create', 'verification', 'send-change-link', 'reset-password'],
            ],
        ]);
    }

    public function actionView()
    {
        $model = $this->findModel();
        $userGroup = Yii::$app->user->identity->group;
        if ($userGroup === $model::ROLE_ADMIN || $userGroup === $model::ROLE_MANAGER) {
        	return ['personal' => $model];
        }
        return ['personal' => $model, 'managers' => $model->getManagers()];
    }

    public function actionCreate()
    {
        $params = Yii::$app->request->getBodyParams();
        $form = new UserRegistration();
        $form->load($params, '');
        if (!$form->validate()) {
            return $form;
        }
        $data = ["UserFull" => $form->attributes];
        $model = new UserFull();
        if ($model->load($data)) {
            $model->setData($form->password);
            if (!$model->validate()) {
                return $model;
            }
            $model->save();
        }

        $content = '
            <p>Уважаемый(ая) ' . $model->name . '!</p>
            <p>Благодарим вас за регистрацию на сайте ГК ЕТС.</p>
            <p>Мы подтвердим ваш аккаунт в ближайшее время или свяжемся с вами для уточнения данных. Обычно это занимает 1-3 рабочих дня.</p>
            <p>После регистрации вам станут доступны для скачивания документы и спецификации о химических товарах, предлагаемых к поставке ГК ЕТС.</p>
            <br>
            <p>С уважением,</p>
            <p>команда ГК ЕТС</p>
        ';
        $replyEmail = Yii::$app->params['noReplyEmail'];
        $namecompany = Yii::$app->params['nameLogo'];
        $res = Yii::$app
            ->mailer
            ->compose()
            ->setFrom([$replyEmail => $namecompany ])
            ->setTo($model->email)
            ->setSubject("Регистрация на сайте")
            ->setHtmlBody($content)
            ->send();
        if (!$res) {
            Yii::error('Unable to send mail to ' . $model->email, 'mailer');
        }

        $userId = $model->user_id;
        $manager = User::find()->select('user_id')->where(['type' => 10, 'status' => 10, 'group' => 10])->one();

        $userCategory = new UserCategory([
        	'category_id' => $form->sphere,
	        'user_id' => $model->user_id,
	        'manager_id' => $manager->id
        ]);
        $userCategory->save();

        $model = new Request();
        $model->load($form->attributes, '');
        $model->status = 0;
        $model->user_id = $userId;
        $model->type = Request::TYPE_REGISTRATION;
        $model->email_confirmed = 0;
        if (!$model->validate()) {
            return $model;
        }
        $model->save();
    }

    public function actionUpdate()
    {
        $model = $this->findModel();
        $params = Yii::$app->request->getBodyParams();
        $form = new UserPost();
        $form->load($params, '');
        if (!$form->validate()) {
            return $form;
        }
        $model->load($form->attributes, '');
        if (!$model->validate()) {
            return $model;
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $transaction->commit();
            } else {
                $transaction->rollBack();
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionVerification()
    {
        $validator = new \yii\validators\EmailValidator();
        $params = Yii::$app->request->getQueryParams();
        if (empty($params["email"])) {
            throw new ForbiddenHttpException(Yii::t('api', 'Email is not set.'));
        }
        if (!$validator->validate($params["email"])) {
            throw new ForbiddenHttpException(Yii::t('api', 'Email is invalid.'));
        };
        $model = User::findByEmail($params["email"], false);
        if (isset($model)) {
            throw new ForbiddenHttpException(Yii::t('api', 'Email already used.'));
        }
    }

    public function actionSendChangeLink()
    {
        $params = Yii::$app->request->getQueryParams();
        $model = new PasswordResetRequestForm();
        $model->load($params, '');
        if (!$model->validate()) {
            return $model;
        }
        if ($model->sendEmail()) {
            return;
        } else {
            throw new ForbiddenHttpException(Yii::t('api', 'Sorry, we are unable to reset password for the provided email address.'));
        }

    }

    public function actionPassword()
    {
        $form = new UserPassword();
        $form->load(Yii::$app->request->getBodyParams(), '');
        if (!$form->validate()) {
            return $form;
        }
        $model = $this->findModel();
        if (!$model || !$model->validatePassword($form->oldPassword)) {
            throw new ForbiddenHttpException(Yii::t('api', 'Incorrect password.'));
        }
        $model->password_hash = Yii::$app->security->generatePasswordHash($form->newPassword);
        if (!$model->validate()) {
            return $model;
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $transaction->commit();
            } else {
                $transaction->rollBack();
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionAuth()
    {
        $params = Yii::$app->request->getQueryParams();
        $form = new UserForm();
        $form->load($params, '');
        if (!$form->validate()) {
            return $form;
        }

        $model = $this->findModel($form->user->user_id);
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'User not found'));
        }
        if (!$model->isActive()) {
            throw new ForbiddenHttpException(Yii::t('api', 'User is not active'));
        }
        $session = Session::start($form->user);

        return [
            'user' => $form->user,
            'Auth-Token' => $session->token,
        ];
    }

    public function actionResetPassword()
    {
        $params = Yii::$app->request->getBodyParams();
        if (empty($params["token"]) || empty($params["password"])) {
            throw new ForbiddenHttpException(Yii::t('api', 'Token or password is empty'));
        }
        try {
            $model = new ResetPasswordForm($params["token"], $params["password"]);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        $model->resetToken();
    }

    /**
     * @param $id
     * @return User
     * @throws NotFoundHttpException
     */
    protected function findModel($id = 0)
    {
        if ($id == 0) {
            return Yii::$app->user->identity;
        }
        $model = User::findOne($id);
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'User not found: {id}', ['id' => $id]));
        }
        return $model;
    }
}
