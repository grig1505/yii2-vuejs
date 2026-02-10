<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\SphereDetail;
use common\models\Sphere;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\NotFoundHttpException;

class SpheresController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['view', 'all-spheres-list'],
            ],
        ]);
    }

    public function actionView($id)
    {
        $model = SphereDetail::find()->andWhere(["sphere_id" => $id])->one();
        if (!isset($model)) {
            throw new NotFoundHttpException(Yii::t('api', 'Sphere not found'));
        }
        return $model;
    }

    public function actionAllSpheresList()
    {
        //$spheres = Sphere::find()->select('name, sphere_id')->orderBy('name')->all();
        $spheres = Sphere::find()->select('sphere.name, sphere_id')->joinWith('translation')->orderBy('sphere_lang.name')->all();
        $result = [];
        foreach ($spheres as $sphere) {
            $result[] = [
                'name' => $sphere->name,
                'url'  => $sphere->name,
                'id'   => $sphere->sphere_id,
            ];
        }

        return $result;
    }
}
