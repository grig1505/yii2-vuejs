<?php

namespace backend\controllers;

use backend\models\ProductAllForm;
use Yii;
use common\models\ProductAll;
use common\models\ProductFiles;
use common\models\User;
use backend\models\ProductAllSearch;
use yii\web\NotFoundHttpException;

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;

/**
 * ProductAllController implements the CRUD actions for ProductAll model.
 */
class ProductAllController extends MainController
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
               // 'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                    'actions' => ['index', 'create', 'update', 'delete', 'delete-image', 'delete-doc','update-field'],
                        'allow' => true,
                        'roles' => [
                            User::ROLE_ADMIN,
                         //   User::ROLE_MANAGER,
                        ],
                      
                    ],
        
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-image' => ['GET'],
                ],
            ],
        ];
    }
 
    /**
     * Lists all ProductAll models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => new ProductAll()
        ]);
    }

	/**
	 * Creates a new ProductAll model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return mixed
	 * @throws \yii\base\Exception
	 */
    public function actionCreate()
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
	    $model = new ProductAllForm(['model' => new ProductAll()]);
	    // $model2 = new ProductAll();
        
        if ($model->process(Yii::$app->request->post())) {
            $this->logUserAction('create', $model->model->product_id, $model->model->name);
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        //    'model2' => $model2,
        ]);
    }

	/**
	 * Updates an existing ProductAll model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\Exception
	 */
    public function actionUpdate($id)
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $model = new ProductAllForm(['model' => $this->findModel($id)]);
       // $model2 = ProductAll::findOne($id);

        if ($model->process(Yii::$app->request->post())) {
            $this->logUserAction('update', $id, $model->model->name);
           // 
          // var_dump($model->image->type);die;
         //  $model->get_file_extension($model->image);//$_FILES['ProductAllForm']['type']
           
        // return $this->redirect(['index']);
        return $this->render('update', [
            'model' => $model
        ]);

        }

        return $this->render('update', [
            'model' => $model,
           // 'model2' => $model2,
        ]);
    }


    public function actionDeleteImage($id)
    {
        $model = ProductAll::findOne($id);
        $file_path = Yii::getAlias('@filepath'.'/'.$model->image);
        // Удалите изображение из базы данных
        if(file_exists($file_path)){
            unlink($file_path);
        }
       
        $model->image = ''; // Предполагаем, что путь к изображению хранится в атрибуте "image"
        $model->save();

        // Отправим ответ в формате JSON
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => true];
    }

    public function actionDeleteDoc($id)
    {
        $model = ProductFiles::findOne($id); 
        //->where(['product_file_id' => $id]);
        $file_path = \Yii::getAlias('@frontend') .'/web/data/'.$model->path;
         
        if(file_exists($file_path)){
           unlink($file_path);
        }
       
        $model->delete(); 

        // Отправим ответ в формате JSON
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => true];
    }
	/**
	 * Deletes an existing ProductAll model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\InvalidConfigException
	 */
 

    public function actionUpdateField($id)
    {
       // $model = new ProductAllForm(['model' => $this->findModel($id)]);
       $model = ProductAll::findOne($id);
        if ($model) {
            // Проверяем текущее значение атрибута
            if ($model->deleted_at == 1) {
                $model->deleted_at = null;
            } else {
                $model->deleted_at = 1;
            }
            
            if ($model->save()) {
                // Успешно обновлено
                 return true;
            } else {
                // Обработка ошибок сохранения
                return false;
            }
        } else {
            // Обработка случая, когда запись не найдена
            return false;
        }
      //  return $this->redirect(['index']);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->logUserAction('delete', $id, $model->name);
        $model->delete();

        return $this->redirect(['index']);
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

    /**
     * Finds the ProductAll model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductAll the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductAll::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
