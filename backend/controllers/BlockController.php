<?php

namespace backend\controllers;

use Yii;
use yii\web\ForbiddenHttpException;
use common\models\Block;
use backend\models\BlockSearch;
use yii\web\Controller;
use common\models\User;
 
use yii\web\NotFoundHttpException;
 
use yii\web\UploadedFile;
use yii\db\mysql\QueryBuilder;
use common\models\BlockLang;


use common\components\AccessControl;
use yii\filters\VerbFilter;
use common\components\AccessRule;
/**
 * BlockController implements the CRUD actions for Block model.
 */
class BlockController extends MainController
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
                        'actions' => ['index', 'create', 'update', 'delete', 'image-upload', 'file-upload','dlfile'],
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
     * Lists all Block models.
     * @return mixed
     */
    public function actionIndex()
    {
        $this->checkAccess($this->action->id);

        $searchModel = new BlockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
           
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Block model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $this->checkAccess($this->action->id);

        $model = new Block();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
         //   $id = $model->block_id;
        //    $model->wrtfiles($id); //запись файлов
            Yii::$app->session->setFlash('success', Yii::t('app', 'Новая запись'));
            return $this->redirect(['index']);
        }
 
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Block model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $this->checkAccess($this->action->id);
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save() ) {
            
           Yii::$app->session->setFlash('success', Yii::t('app', 'Обновили запись'));
        } 
        return $this->render('update', [
            'model' => $model,
        ]);
    }    
    
    public function dlfile($id,$lang)//
    {
     
       // $this->checkAccess($this->action->id);
       $model = $this->findModel($id);
 
 
       $dir = Yii::getAlias('@file_block'.'/pdf/');
       
        $filebd = 'hrefpdf' . '_' . $lang;

        if(file_exists($dir.$filebd)){
            unlink($dir.$filebd); //удаление файла из папки
        }
        $deletefile = BlockLang::find()->where(['owner_id' => $id, 'language' => $lang])->one();
        $deletefile->hrefpdf = '';
        $deletefile->save(false);
        Yii::$app->session->setFlash('success', 'Файл удален');
        return $this->render('update', ['model' => $model]);
    }

 

    /**
     * Deletes an existing Block model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->checkAccess($this->action->id);

        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('success', Yii::t('app', 'Deleted successfully'));
        return $this->redirect(['index']);
    }

    /**
     * Finds the Block model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Block the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Block::find()
            ->multilingual()
            ->andWhere(['block_id' => $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException(Yii::t('main', 'The requested page does not exist'));
        }
        return $model;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (empty(Yii::$app->user->identity) || !(Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN)) {
            return $this->redirect('/');
        }
    }
}
