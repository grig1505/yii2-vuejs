<?php

namespace backend\controllers;

use Yii;
use common\models\Contact;
use common\models\User;
use backend\models\ContactSearch;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
 

use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * ContactController implements the CRUD actions for Contact model.
 */
class ContactController extends MainController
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
                        'actions' => ['index', 'create', 'update', 'delete', 'image-upload', 'file-upload','imgs-del'],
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
     * Lists all Contact models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new ContactSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Contact model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if ($response = $this->skipForRestrictedUser()) {
            return $response;
        }
        $this->checkAccess($this->action->id);

        $model = new Contact();
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->logUserAction('create', $model->primaryKey, $model->name);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Новая запись'));
            return $this->redirect(['index']);
        }
/*         $model->loadImagesFromPost();
        if ($model->load(Yii::$app->request->post())) {
            $model->loadImagesFromPost();
            if ($model->validate() && $model->uploadImages() && $model->save()) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Saved successfully'));
                return $this->redirect(['update', 'id' => $model->primaryKey]);
            }
        } */
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Contact model.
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
            $this->logUserAction('update', $id, $model->name);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Обновили запись'));
            //return $this->redirect(['index']);
            return $this->render('update', ['model' => $model]);
        }else {             
            $model->direction_file =  $model->direction;
            return $this->render('update', ['model' => $model]);
        }
/*         if ($model->load(Yii::$app->request->post())) {
            $model->loadImagesFromPost();
          
            if ($model->validate() && $model->uploadImages() && $model->save()) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Saved successfully'));
                return $this->redirect(['update', 'id' => $model->primaryKey]);
            }
        } */

        return $this->render('update', [
            'model' => $model,
        ]);
    }
    
    //UPDATE `news` SET `img` = '' WHERE `news`.`id` = 18; 
    //SELECT `img` FROM `news` WHERE `id` = 18
    //   /admin/news/imgs-del?id=18
    public function actionImgsDel($id){     
       $dir = Yii::getAlias('@file'.'/pdf/');
       $del = Contact::findOne($id);

       if(file_exists($dir.$del->direction)){
         unlink($dir.$del->direction);
       }
     // $del = Contact::findOne($id);
      //Yii::$app->db->createCommand("UPDATE `contact` SET `direction`='' WHERE `contact_id`=$id")->execute();
      if(!empty($del->direction)){
        $del->direction = '';
        $del->save();
      }

        return true;
    }
    
    
     /**
     * Deletes an existing Contact model.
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
        $del = $this->findModel($id);
        $this->logUserAction('delete', $id, $del->name);
        
        $dir = Yii::getAlias('@file'.'/pdf/');
 
        if($dir.$del->direction){
          unlink($dir.$del->direction);
        }

        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', Yii::t('app', 'Deleted successfully'));
        return $this->redirect(['index']);
    }

    /**
     * Finds the Contact model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Contact the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Contact::find()
            ->multilingual()
            ->andWhere(['contact_id' => $id])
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
            throw new ForbiddenHttpException(Yii::t('backend', 'Access denied'));
        }
    }
}
