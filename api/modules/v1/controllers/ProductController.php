<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\ProductDetail;
use api\modules\v1\models\ProductNoDetail;
use api\modules\v1\models\ProductVeryShort;
use api\modules\v1\models\search\ProductSearch;
use common\models\Product;
use yii\db\Expression;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

class ProductController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index', 'view', 'all-products-list'],
            ],
        ]);
    }

    public function actionIndex()
    {
        return (new ProductSearch())->search(Yii::$app->request->queryParams);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    protected function findModel($id)
    {
        $model = ProductDetail::find()
            ->andWhere(['product_id' => $id])
            ->one();

        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Product not found'));
        }

        $cats = [];

        if (Yii::$app->user->identity) {
            $cats = array_map(function ($e) {
                return $e->category_id;
            }, Yii::$app->user->identity->userCategories);
        }

        $allowed = false;

        foreach ($model->productCategories as $cat) {
            if (in_array($cat->category_id, $cats)) {
                $allowed = true;
            }
        }

        if ($allowed) {
            return $model;
        } else {
            return ProductNoDetail::find()
                ->andWhere(['product_id' => $id])
                ->one();
        }
    }

    public function actionAllProductsList()
    {
        //new Expression(" REGEXP '^[А-яа-яA-za-z0-9]'")
        //LEFT('name',1)
        $products = Product::find()->select('name, product_id')->orderBy('name')->all();
        $result = [];
        foreach ($products as $product) {
            $result[] = [
                'name' => $product->name,
                'url'  => $product->name,
                'id'   => $product->product_id,
                //'bukva' => mb_substr((string)$product->name, 0, 1, "UTF-8"),
            ];
        }
      //  var_dump($result);die;
        return $result;
    }
}
