<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Block;
use api\modules\v1\models\BlockShort;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\helpers\ArrayHelper;

class ImportController extends Controller
{
    static $token = "Import-Auth-Token";

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['import'],
            ],
        ]);
    }

    public function actionImport()
    {
       if (Yii::$app->request->getHeaders()->get(self::$token) !== Yii::$app->params['importKey']) {
            throw new ForbiddenHttpException(Yii::t('api', 'Access denied.'));
        } 
       /*  $json = file_get_contents('php://input');//  files/222.json
    
        json_decode($json);
        if (json_last_error() != JSON_ERROR_NONE) {
            throw new ForbiddenHttpException(Yii::t('api', 'Malformed JSON.'));
        } 

        try {
            Yii::$app->import->queueImport($json);
            Yii::$app->import->importGlobal();
        } catch (\Throwable $e) {
           throw new ServerErrorHttpException($e->getMessage());
        }  */
        return ["finished" => true];
    }
}