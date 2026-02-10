<?php

namespace backend\controllers;

use common\components\multilingual\behaviors\MultilingualBehavior;
use Yii;
use common\models\CategoryAll;
use backend\models\User;
use backend\models\CategoryEditSearch;
use yii\caching\TagDependency;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
 

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * CategoryEditController implements the CRUD actions for CategoryAll model.
 */
class CategoryEditController extends MainController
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
                        'actions' => ['index', 'create', 'update', 'delete', 'view'],//'saveModel'
                        'allow' => true,
                        'roles' => [
							User::ROLE_ADMIN,
						],
                    ],
                ],
            ], 
			'verbs' => [
				'class'   => VerbFilter::class,
				'actions' => [
					'delete' => ['POST'],
				],
			],
		];
	}

	/**
	 * Lists all CategoryAll models.
	 * @return mixed
	 */
	public function actionIndex()
	{
		$this->checkAccess($this->action->id);
	    $mod = new CategoryAll();
		return $this->render('index', [
			'mod' => $mod,
		]);
	}

	/**
	 * Displays a single CategoryAll model.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($id)
	{
		$this->checkAccess($this->action->id);
		return $this->render('view', [
			'model' => $this->findModel($id),
		]);
	}

	/**
	 * Creates a new CategoryAll model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return mixed
	 * @throws \yii\base\InvalidConfigException
	 */
	public function actionCreate()
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$this->checkAccess($this->action->id);
		$model = new CategoryAll();

		return $this->saveModel($model, 'create');
	}

	/**
	 * Updates an existing CategoryAll model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\InvalidConfigException
	 */
	public function actionUpdate($id)
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$this->checkAccess($this->action->id);
		$model = $this->findModel($id);

		return $this->saveModel($model, 'update');
	}

	/**
	 * Deletes an existing CategoryAll model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\InvalidConfigException
	 */
	public function actionDelete($id)
	{
		if ($response = $this->skipForRestrictedUser()) {
			return $response;
		}
		$model = $this->findModel($id);
		$this->logUserAction('delete', $id, $model->name);
	 	//$this->checkAccess($this->action->id);
		$model->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the Category model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param integer $id
	 * @return CategoryAll the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		$this->checkAccess($this->action->id);
		$model = CategoryAll::find()
			->multilingual()
			->where(['category_id' => $id])
			->one();

		if ($model === null) {
			throw new NotFoundHttpException('The requested page does not exist.');
		}

		return $model;
	}

	/**
	 * @param CategoryAll $model
	 * @param          $view
	 * @return string|\yii\web\Response
	 * @throws \yii\base\InvalidConfigException
	 */
	private function saveModel(CategoryAll $model, $view)
	{
		$this->checkAccess($this->action->id);
		$data = Yii::$app->request->post($model->formName());

		if (!empty($data)) {
			/** @var MultilingualBehavior $behavior */
			$behavior = $model->getBehavior('multilingual');
			foreach (array_keys($behavior->languages) as $language) {
				if (empty(ArrayHelper::getValue($data, 'name_' . $language))) {
					continue;
				}

				foreach (['name', 'description', 'meta_description'] as $attr) {
					$data[$attr] = ArrayHelper::getValue($data, $attr . '_' . $language);
				}

				break;
			}

			$parentId = ArrayHelper::getValue($data, 'parent_id');
			$level = 0;
			while (($cat = CategoryAll::findOne($parentId)) !== null) {
				$level++;
				$parentId = $cat->parent_id;
			}

			$data['level'] = $level;

			if (empty($data['original_id'])) {
				$data['original_id'] = 'no-original-id';
			}

			if (empty($data['order'])) {
				$data['order'] = 0;
			}
		}

		if ($model->load([$model->formName() => $data]) && $model->save()) {
			$this->logUserAction($view, $model->category_id, $model->name);
			return $this->redirect(['category-edit/index']);
		}

		return $this->render($view, [
			'model' => $model,
		]);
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
