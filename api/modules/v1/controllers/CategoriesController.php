<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\CategoryDetail;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\NotFoundHttpException;

class CategoriesController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['view'],
            ],
        ]);
    }

    public function actionView($id)
    {
        $model = CategoryDetail::find()->andWhere(["category_id" => $id])->one();
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Category not found'));
        }
        return $model;
    }
}
