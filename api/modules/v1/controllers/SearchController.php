<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\search\SearchSearch;
use api\modules\v1\models\CategoryShort;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use Yii;

class SearchController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index', 'search', 'autocomplete', 'view', 'search-department'],
            ],
        ]);
    }

    public function actionIndex()
    {
        return (new ProductSearch())->search(Yii::$app->request->queryParams);
    }

    public function actionSearchDepartment($id)
    {
        $search = Yii::$app->request->getQueryParam('query');
        if (empty($search)) {
            throw new ForbiddenHttpException(Yii::t('api', 'Query is not set.'));
        }
        return (new SearchSearch())->searchDepartment(Yii::$app->request->queryParams, $this->findDept($id)->category_id, $search);
    }

    public function actionAutocomplete()
    {
        $search = Yii::$app->request->getQueryParam('query');
        if (empty($search)) {
            throw new ForbiddenHttpException(Yii::t('api', 'Query is not set.'));
        }
        return (new SearchSearch())->autocomplete($search);
    }

    public function actionSearch()
    {
        $search = Yii::$app->request->getQueryParam('query');
        if (empty($search)) {
            throw new ForbiddenHttpException(Yii::t('api', 'Query is not set.'));
        }
        return (new SearchSearch())->search($search);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    protected function findDept($id)
    {
        $model = CategoryShort::find()
            ->andWhere(['category_id' => $id])
            ->parent()
            ->one();
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Department not found'));
        }
        return $model;
    }

    protected function findModel($id)
    {
        $model = ProductDetail::find()
            ->multilingual()
            ->andWhere(['product_id' => $id])
            ->one();
        if (!isset($model) || !($model->active)) {
            throw new NotFoundHttpException(Yii::t('api', 'Product not found'));
        }
        return $model;
    }
}
