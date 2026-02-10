<?php

namespace backend\controllers;

use Yii;
use backend\models\PublicationSearch;
use common\models\Publication;

use yii\web\NotFoundHttpException;
use common\models\User;
use yii\web\ForbiddenHttpException;


use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;

/**
 * PublicationController implements the CRUD actions for Publication model.
 */
class PublicationController extends MainController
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
     * Lists all Publication models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new PublicationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Publication model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $this->checkAccess($this->action->id);

        $model = new Publication();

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
     * Updates an existing Publication model.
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
     * Deletes an existing Publication model.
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
     * Finds the Publication model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Publication the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Publication::find()
            ->multilingual()
            ->andWhere(['publication_id' => $id])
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
