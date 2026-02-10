<?php

namespace backend\controllers;

use backend\models\User;
use backend\models\UserForm;
use backend\models\UserSearch;
use Yii;

use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;


use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends MainController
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
						'roles' => [
							'@' //User::ROLE_ADMIN,
						],
					],
				],
			],
			'verbs'  => [
				'class'   => VerbFilter::class,
				'actions' => [
					'delete' => ['POST'],
				],
			],
		];
	}

	/**
	 * Lists all User models.
	 * @return mixed
	 * @throws ForbiddenHttpException
	 */
	public function actionIndex()
	{
		$this->checkAccess();

		$searchModel = new UserSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		
/* 		$managers = User::find()
		->joinWith('userCategories')
		->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
		->andWhere([\common\models\UserCategory::tableName() . '.category_id' => 2191])
		->all(); */
		return $this->render('index', [
			'searchModel'  => $searchModel,
			'dataProvider' => $dataProvider,
			//'managers' => $managers,

		]);
	}

//    /**
//     * Displays a single User model.
//     * @param integer $id
//     * @return mixed
//     * @throws NotFoundHttpException if the model cannot be found
//     */
//    public function actionView($id)
//    {
//        $this->checkAccess($this->action->id);
//
//        return $this->render('view', [
//            'model' => $this->findModel($id),
//        ]);
//    }

	/**
	 * Creates a new User model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return mixed
	 * @throws ForbiddenHttpException
	 * @throws \yii\base\Exception
	 */
  	public function actionCreate()
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$this->checkAccess();

		$model = new UserForm(['model' => new \common\models\User()]);

		if ($model->process(Yii::$app->request->post())) {
			$this->logUserAction('create', $model->model->user_id, $model->model->name);
			return $this->redirect(['index']);
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}  

	/**
	 * Updates an existing User model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws ForbiddenHttpException
	 * @throws \yii\base\Exception
	 */
	public function actionUpdate($id)
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$this->checkAccess();
		$model = new UserForm(['model' => $this->findModel($id)]);

		if ($model->process(Yii::$app->request->post())) {
			$this->logUserAction('update', $id, $model->model->name);
			return $this->redirect(['index']);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing User model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param integer $id
	 * @return mixed
	 * @throws ForbiddenHttpException
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \Throwable
	 * @throws \yii\db\StaleObjectException
	 */
	public function actionDelete($id)
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$this->checkAccess();
		$model = $this->findModel($id);
		$this->logUserAction('delete', $id, $model->name);
		$model->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the User model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param integer $id
	 * @return \common\models\User the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = \common\models\User::findOne($id)) !== null) {
			return $model;
		} else {
			throw new NotFoundHttpException(Yii::t('backend', 'The requested page does not exist'));
		}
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

	public function checkAccess()
	{
		if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN)) {
			return $this->redirect('/');
		}
	}
}
