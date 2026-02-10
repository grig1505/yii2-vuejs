<?php

namespace backend\controllers;

use Yii;
use common\models\Request;
use backend\models\User;
use backend\models\RequestSearch;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;

/**
 * RequestController implements the CRUD actions for Request model.
 */
class RequestController extends MainController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
				'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class,
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],//User::ROLE_ADMIN,
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Request models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new RequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort->defaultOrder = ['status' => SORT_ASC, 'created_at' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $this->checkAccess($this->action->id);

        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    /**
     * Approve an existing Request model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($this->action->id, $model);
        $user = $this->findUser($model->email);
        if ($model->type == $model::TYPE_REGISTRATION) {
            $user->status = $user::STATUS_ACTIVE;
            $user->save(false);
            //$model->sendRegistered($user);
        }
        $user->addCategory($model->category_id);
        $model->status = $model::STATUS_APPROVED;
        $model->save(false);

        $namecompany = Yii::$app->params['nameLogo'];

        $content = '
            <p>Уважаемый(ая) ' . $model->name . '!</p>
            <p>Ваша заявка на регистрацию на сайте <a href="https://'.$namecompany.'.com/">'.$namecompany.'.com</a> подтверждена менеджером. Ваш личный кабинет активирован. Вы можете авторизоваться на сайте с указанными вами при регистрации учетными данным.</p>
            <p>Вам предоставлен доступ к документам и спецификациям о химических товарах, предлагаемых к поставке, а также данные об их производителе. Информация отображается на странице продукта в категории, указанной вами при регистрации. Если информация не отображается, пожалуйста, обновите страницу.</p>
            <p>Просим обратить внимание, что доступ предоставлен к только к разделу, указанному при регистрации (например, "Покрытия"). Если вам необходим доступ к документам в других разделах сайта, пожалуйста, обратитесь к вашему менеджеру. Его контакты указаны в вашем "Профиле", во вкладке "Мои менеджеры". </p>
            <p>По техническим вопросам, связанным с работой сайта, пожалуйста, пишите на: <a href="mailto:'.$namecompany.'-support@'.$namecompany.'.com">'.$namecompany.'-support@'.$namecompany.'.com</a> Желаем вам приятной работы с нашим сервисом.</p>
            <br>
            <p>С уважением,</p>
            <p>команда</p>
        ';

        $noreplyemail = Yii::$app->params['noReplyEmail'];

        $res = Yii::$app
            ->mailer
            ->compose()
            ->setFrom([ $noreplyemail => $namecompany])
            ->setTo($model->email)
            ->setSubject("Подтверждение аккаунта на сайте")
            ->setHtmlBody($content)
            ->send();
        if (!$res) {
            Yii::error('Unable to send mail to ' . $model->email, 'mailer');
        }

        return $this->redirect(['index']);
    }

    /**
     * Approve for Support type only
     */

    public function actionApprove($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($this->action->id, $model);
        if ($model->type != $model::TYPE_SITE_SUPPORT)
            $user = $this->findUser($model->email);
        $model->status = $model::STATUS_APPROVED;
        $model->save(false);
        return $this->redirect(['index']);
    }

    /**
     * Decline an existing Request model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDecline($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($this->action->id, $model);
        if ($model->type != $model::TYPE_SITE_SUPPORT) {
            $model->sendDeclined($this->findUser($model->email));
        }
        $model->status = $model::STATUS_DECLINED;
        $model->save(false);

        $namecompany = Yii::$app->params['nameLogo'];
        $content = '
            <p>Уважаемый(ая) ' . $model->name . '!</p>
            <p>К сожалению, мы не можем подтвердить ваш аккаунт на сайте <a href="https://'.$namecompany.'.com/">'.$namecompany.'.com</a></p>
            <p>Для уточнения информации, пожалуйста, обратитесь к вашему менеджеру.</p>
            <br>
            <p>С уважением,</p>
            <p>команда</p>
        ';
        $noreplyemail = Yii::$app->params['noReplyEmail'];
        $res = Yii::$app
            ->mailer
            ->compose()
            ->setFrom([ $noreplyemail => $namecompany])
            ->setTo($model->email)
            ->setSubject("Уведомление об отказе в регистрации на сайте")
            ->setHtmlBody($content)
            ->send();
        if (!$res) {
            Yii::error('Unable to send mail to ' . $model->email, 'mailer');
        }

        return $this->redirect(['index']);
    }

    /**
     * Deletes an existing Request model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->checkAccess($this->action->id);

        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Request model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Request the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Request::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function findUser($email)
    {
        if (($model = User::findOne(['email' => $email])) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('No user found.');
        }
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN || Yii::$app->user->identity->group === \backend\models\User::ROLE_MANAGER)) {
            return $this->redirect('/');
        }
    }
}
