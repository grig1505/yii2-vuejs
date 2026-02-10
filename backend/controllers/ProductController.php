<?php

namespace backend\controllers;

use backend\models\ProductForm;
use Yii;
use common\models\Product;
use common\models\User;
use backend\models\ProductSearch;
use yii\web\NotFoundHttpException;

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends MainController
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
                    'actions' => ['index', 'create', 'update', 'delete', 'delete-image'],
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
 
/*     public function actions()
    {
        return [
            'image-upload' => [
                'class' => 'vova07\imperavi\actions\UploadFileAction',
                'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl('/images/'),
                'path' => '@backend/web/uploads',
                'uploadOnlyImage' => true,
                'options' => ['only' => ['*.jpg', '*.jpeg', '*.png']],
            ],
            'file-upload' => [
                'class' => 'vova07\imperavi\actions\UploadFileAction',
                'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl('/files/'),
                'path' => '@backend/web/uploads',
                'uploadOnlyImage' => true,
                'options' => ['only' => ['*.jpg', '*.jpeg', '*.png']],
            ],
        ];
    } */
    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => new Product()
        ]);
    }

//    /**
//     * Displays a single Product model.
//     * @param integer $id
//     * @return mixed
//     * @throws NotFoundHttpException if the model cannot be found
//     */
//    public function actionView($id)
//    {
//        return $this->render('view', [
//            'model' => $this->findModel($id),
//        ]);
//    }

	/**
	 * Creates a new Product model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return mixed
	 * @throws \yii\base\Exception
	 */
    public function actionCreate()
    {
	    $model = new ProductForm(['model' => new Product()]);
	   // $model2 = new Product();
        
        if ($model->process(Yii::$app->request->post())) {
          
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        //    'model2' => $model2,
        ]);
    }

	/**
	 * Updates an existing Product model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\Exception
	 */
    public function actionUpdate($id)
    {
        $model = new ProductForm(['model' => $this->findModel($id)]);
       // $model2 = Product::findOne($id);

        if ($model->process(Yii::$app->request->post())) {
           // 
          // var_dump($model->image->type);die;
         //  $model->get_file_extension($model->image);//$_FILES['ProductForm']['type']
           
         return $this->redirect(['index']);

        }

        return $this->render('update', [
            'model' => $model,
           // 'model2' => $model2,
        ]);
    }


    public function actionDeleteImage($id)
    {
        $model = Product::findOne($id);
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
	/**
	 * Deletes an existing Product model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param integer $id
	 * @return mixed
	 * @throws NotFoundHttpException if the model cannot be found
	 * @throws \yii\base\InvalidConfigException
	 */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }



    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
