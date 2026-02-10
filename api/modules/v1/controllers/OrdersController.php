<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use common\models\RequestProduct;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
class OrdersController extends Controller
{


    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            //'class' => 'yii\filters\ContentNegotiator',
/*             'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ], */
            'authenticator' => [
                'optional' => ['index','view'],
            ],
        ]);
    }


    public function actionIndex()
    { 
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $token = Yii::$app->params['KeyApi'];
        if (Yii::$app->request->getHeaders()->get($token) !== Yii::$app->params['OrdersKey']) {
            throw new ForbiddenHttpException(Yii::t('api', 'Access denied.'));
         } 
        
        //$RequestProduct;
        //$Request;

        //$products = Product::find()->select('name, product_id')->orderBy('name')->all();
        //isset($data->category) ? $data->category->name : Yii::t('backend', 'No department');
        //Request   
        $ReqProduct = RequestProduct::find()->all();//->select('request_id, email, city, created_at')->asArray()
        //{"id":17,"category_id":2336, "departament_id":1913, "product_id":767}
        //https://site.com/catalog/pektiny-vysokoeterificirovannye-2336
        //Пищевые ингредиенты|Пектины|Пектины высокоэтерифицированные|Пектин яблочный HSA 104 (ВЭ) || departament_id: Пектины высокоэтерифицированные || product_id: Пектин яблочный HSA 104 (ВЭ)}
        //  var_dump($ReqProduct);die;
        $ReqProduct = array_map(function($ReqProduct) {
            return array(
                        'id'=> $ReqProduct['request_id'],
                      //  'category_id'=> $ReqProduct['category_id'],
                     //   'departament_id'=> $ReqProduct['departament_id'], // $ReqProduct['categoryru']['name'] Пектины высокоэтерифицированные
                    //    'product_id'=> $ReqProduct['product_id'],
                    //    'date'=> \Yii::$app->formatter->asDate($ReqProduct['created_at'], "php:d-m-Y"),
                     //    'office'=> $ReqProduct['office'],
                     //    'city' =>  $ReqProduct['city']
                        );
        }, $ReqProduct); 

        $json = Json::encode($ReqProduct);
 
        //var_dump(Yii::$app->response->format);die;

         return $json;
         // return ["finished" => true];
    }

    public function actionView($id)
    {
        $token = Yii::$app->params['KeyApi'];
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
         if (Yii::$app->request->getHeaders()->get($token) !== Yii::$app->params['OrdersKey']) {
            throw new ForbiddenHttpException(Yii::t('api', 'Access denied.'));
           }  

        $model = RequestProduct::find()->andWhere(["request_id" => $id])->one();
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Order not found'));
        }
        return $model;
    }


}