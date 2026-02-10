<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\helpers\ArrayHelper;

class CountriesController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index'],
            ],
        ]);
    }

    public function actionIndex()
    {
        return User::getCountriesMapping();
    }
}