<?php

namespace backend\controllers;

use backend\models\User;
use backend\models\ClientSearch;
use Yii;

use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * ClientController implements the CRUD actions for User model.
 */
class ClientController extends MainController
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
     * Lists all User models.
     * @return mixed
     */
     public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }  

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
/*     public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($this->action->id, $model);

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                $model->saveValues("\common\models\Category", "\common\models\UserCategory", "user_categories", "userCategories", "category_id");
                return $this->redirect(['index']);
            }
        }
        $model->loadValues("user_categories", "userCategories", "category_id");
        return $this->render('update', [
            'model' => $model,
        ]);
    } */

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException(Yii::t('backend', 'The requested page does not exist'));
        }
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN || Yii::$app->user->identity->group === \backend\models\User::ROLE_MANAGER)) {
          //  throw new ForbiddenHttpException(Yii::t('backend', 'Access denied'));
          return $this->redirect('/');
        }

        //if (Yii::$app->user->identity->group === \backend\models\User::ROLE_RESTAURANT) {
        //    if ($model && !($model->group === \backend\models\User::ROLE_RESTAURANT_OPERATOR && $model->restaurant_id == Yii::$app->user->identity->restaurant_id))
        //        throw new ForbiddenHttpException(Yii::t('backend', 'Access denied'));
        //}
    }
}
