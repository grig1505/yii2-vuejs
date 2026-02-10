<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\search\PublicationSearch;
use api\modules\v1\models\PublicationDetail;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use Yii;

class PublicationsController extends Controller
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
        return (new PublicationSearch())->search(Yii::$app->request->queryParams);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    protected function findModel($id)
    {
        $model = PublicationDetail::find()
            ->multilingual()
            ->andWhere(['publication_id' => $id])
            ->one();
        if (!isset($model) || !($model->active)) {
            throw new NotFoundHttpException(Yii::t('api', 'Publication not found'));
        }
        return $model;
    }
}
