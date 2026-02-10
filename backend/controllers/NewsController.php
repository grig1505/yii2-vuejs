<?php

namespace backend\controllers;

use backend\models\NewsSearch;
use common\models\News;
use common\models\User;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * NewsController implements the CRUD actions for News model.
 */
class NewsController extends MainController
{
    /**
     * @inheritdoc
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
                        'actions' => ['index', 'create', 'update', 'delete', 'image-upload', 'file-upload'],
                        'allow' => true,
                        'roles' => [
                            User::ROLE_ADMIN,
                        ],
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
     * @return array
     */
    public function actions()
    {
        return [
            'image-upload' => [
                'class' => 'vova07\imperavi\actions\UploadFileAction',
                'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl('/images/'),
                'path' => '@frontend/web/images',
            ],
            'file-upload' => [
                'class' => 'vova07\imperavi\actions\UploadFileAction',
                'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl('/files/'),
                'path' => '@frontend/web/files',
                'uploadOnlyImage' => false,
            ],
        ];
    }

    /**
     * Lists all News models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new NewsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new News model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $this->checkAccess($this->action->id);

        $model = new News();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->logUserAction('create', $model->primaryKey, $model->title);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Saved successfully'));
            return $this->redirect(['update', 'id' => $model->primaryKey]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing News model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $this->checkAccess($this->action->id);

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->logUserAction('update', $id, $model->title);
            Yii::$app->session->setFlash('success', Yii::t('main', 'Saved successfully'));
            return $this->redirect(['index', 'id' => $model->primaryKey]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing News model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $this->checkAccess($this->action->id);
        $model = $this->findModel($id);
        $this->logUserAction('delete', $id, $model->title);
        $model->delete();
        Yii::$app->session->setFlash('success', Yii::t('app', 'Deleted successfully'));
        return $this->redirect(['index']);
    }

    /**
     * Finds the News model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return News the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = News::find()
            ->multilingual()
            ->andWhere(['news_id' => $id])
            ->one();
        if (!$model) {
            throw new NotFoundHttpException(Yii::t('main', 'The requested page does not exist'));
        }
        return $model;
    }

    /**
     * Пропускает действие для пользователя с id = 2 (перенаправляет на index)
     * @return \yii\web\Response|null Редирект на index или null, если пользователь не ограничен
     */
    protected function skipForRestrictedUser()
    {
        if (Yii::$app->user->identity && Yii::$app->user->identity->id == 2) {
            return $this->redirect(['index']);
        }
        return null;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN)) {
            return $this->redirect('/');
        }
    }
}
