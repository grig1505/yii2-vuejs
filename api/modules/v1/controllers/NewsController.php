<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\search\NewsSearch;
use api\modules\v1\models\NewsDetail;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\NotFoundHttpException;

class NewsController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index', 'view'],
            ],
        ]);
    }

    public function actionIndex()
    {
        return (new NewsSearch())->search(Yii::$app->request->queryParams);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    protected function findModel($id)
    {
        $model = NewsDetail::find()
            ->multilingual()
            ->andWhere(['news_id' => $id])
            ->one();
        if (!isset($model) || !($model->active)) {
            throw new NotFoundHttpException(Yii::t('api', 'News not found'));
        }
        return $model;
    }
}
