<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Department;
use api\modules\v1\models\DepartmentDetail;
use common\models\Category;
use common\models\Request;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\NotFoundHttpException;

class DepartmentController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['sphere', 'types', 'department-list', 'view','on-main'],
            ],
        ]);
    }

    public function actionDepartmentList()
    {
        return Department::find()
            ->parent()
	        ->with(['translation'])
            ->all();
    }

    public function actionView($id)
    {
        $model = DepartmentDetail::find()->andWhere(["category_id" => $id])->parent()->one();
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Department not found'));
        }
        return $model;
    }

    public function actionOnMain()
    {
       
    //new Expression(" REGEXP '^[А-яа-яA-za-z0-9]'")
    //LEFT('name',1)
    $deps = Department::find()
    ->with(['translation'])
    ->where(['on_main' => 1])
    ->all();
    $result = [];
    foreach ($deps as $dep) {
        
        $result[] = [
            'id' => $dep->category_id,
            'title'  => $dep->name,
            'icon'  => $dep->on_main_icon,
            'under_url'  => $dep->on_main_url,
        ];
    }
    //  var_dump($result);die;
    return $result;
       
    }

    public function actionSphere()
    {
        return Category::getFilterMappingTop();
    }

    public function actionTypes()
    {
        return Request::getTypeMappingShort();
    }
}
