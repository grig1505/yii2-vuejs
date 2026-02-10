<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Block;
use api\modules\v1\models\BlockShort;
use api\modules\v1\models\Department;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\helpers\ArrayHelper;

class ContentController extends Controller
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
        $result = [
            'individual' => $model = Block::find()->andWhere(['type' => Block::TYPE_INDIVIDUAL])->all(),
            'categories' => $model = BlockShort::find()->andWhere(['type' => Block::TYPE_CATEGORIES])->all(),
            'products' => $model = BlockShort::find()->andWhere(['type' => Block::TYPE_PRODUCTS])->all(),
            'deps' => $model = Department::find()->with(['translation'])->where(['on_main' => 1])->all(),
        ];

        foreach ($result['categories'] AS $key => $value) {
            $url = parse_url($value->href);
            $result['categories'][$key]->href = (isset($url['path']) AND $url['path']) ? $url['path'] : $value->href;
        }

        foreach ($result['individual'] AS $key => $value) {
            $url = parse_url($value->href);
            $result['individual'][$key]->href = (isset($url['path']) AND $url['path']) ? $url['path'] : $value->href;
        }

        foreach ($result['products'] AS $key => $value) {
            $url = parse_url($value->href);
            $result['products'][$key]->href = (isset($url['path']) AND $url['path']) ? $url['path'] : $value->href;
        }
        
        foreach ($result['deps'] AS  $key => $dep) {
         
            $result['deps'][$key] = [
                'id' => $dep->category_id,
                'title'  => $dep->name,
                'icon'  => $dep->on_main_icon,
                'under_url'  => $dep->on_main_url,
                'order'  => $dep->order,
            ];
        }
        
        return $result;
    }
}
