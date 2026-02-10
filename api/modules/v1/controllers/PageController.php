<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Page;
use api\modules\v1\models\PageList;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\helpers\ArrayHelper;

class PageController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['view', 'index'],
            ],
        ]);
    }

    public function actionIndex()
    {
        return PageList::find()
            ->joinWith(['translation' => function (ActiveQuery $query) {
                /** @var ActiveRecord $modelClass */
                $modelClass = $query->modelClass;
                return $query->andFilterWhere([$modelClass::tableName() . '.[[active]]' => 1]);
            }])
            ->andWhere(['<>', 'slug', 'user-agreement'])
            ->all();
    }

    public function actionView($slug)
    {
        $model = $this->findModel($slug);
        return $model;
    }

    protected function findModel($id)
    {
        $model = Page::find()
            ->multilingual()
            ->andWhere(['slug' => $id])
            ->one();
        if (!isset($model) || !($model->active)) {
            throw new NotFoundHttpException(Yii::t('api', 'Page not found'));
        }
        return $model;
    }
}