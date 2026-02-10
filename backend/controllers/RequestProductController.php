<?php

namespace backend\controllers;

use Yii;
use common\models\RequestProduct;
use backend\models\User;
use backend\models\RequestProductSearch;

use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;


use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * RequestController implements the CRUD actions for Request model.
 */
class RequestProductController extends MainController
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
                        'roles' => ['@'],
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
     * Lists all RequestProduct models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new RequestProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
//        echo "<pre>";
//        print_r($searchModel);
//        die;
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
     * Approve an existing RequestProduct model.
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
            $model->sendRegistered($user);
        }
        $user->addCategory($model->category_id);
        $model->status = $model::STATUS_APPROVED;
        $model->save(false);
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
     * Decline an existing RequestProduct model.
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
        return $this->redirect(['index']);
    }

    /**
     * Deletes an existing RequestProduct model.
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
     * @return RequestProduct the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = RequestProduct::findOne($id)) !== null) {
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
                 //  throw new ForbiddenHttpException(Yii::t('backend', 'Access denied'));
          return $this->redirect('/');
        }
    }
}
