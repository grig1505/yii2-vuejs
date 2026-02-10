<?php

namespace api\modules\v1\models;

use Yii;

class SphereDetail extends \common\models\Sphere
{
    protected $parent;

    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */

    public function getTopId($id)
    {
        $cats = SphereShort::find()
            ->andWhere(['=', 'sphere_id', $id])
            ->all();
        foreach ($cats as $cat) {
            if ($cat->parent_id) {
                $this->getTopId($cat->parent_id);
            } else {
                $this->parent = $cat->sphere_id;
            }
        }
        return $this->parent;
    }

    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */

    public function getTree($id)
    {
        $arr = [];
        $cats = SphereShort::find()
            ->andWhere(['=', 'parent_id', $id])
            ->all();

        foreach ($cats as $cat) {
            $arr[] = [
                "id" => $cat->sphere_id,
                "title" => $cat->name,
                "children" => $this->getTree($cat->sphere_id),
            ];
        }
        return $arr;
    }

    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'sphere_id',
            'title' => 'name',
            'description',
            'manager' => function (self $model) {
                $mans = [];
                if (!empty($model["sphere_id"])) {
                    $catId = $model->getTopId($model["sphere_id"]);
                    $ident = Yii::$app->user->identity;
                    if ($ident) {
                        foreach ($ident->getManagers() as $manager) {
                            if ($manager["departmentId"] == $catId && $manager["id"]) {
                                $mans[$manager["id"]] = [
                                    'id' => $manager["id"],
                                    'name' => $manager["name"],
                                    'city' => $manager["city"],
                                    'phone' => $manager["phone"],
                                    'phoneExt' => $manager["phoneExt"],
                                ];
                            }
                        }
                    }
                    $manager = User::find()
                        ->joinWith('userCategories')
                        ->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
                        ->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $catId])
                        ->distinct()->one();
                }
                if (!empty($manager)) {
                    if ($manager->phone) {
                        $pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
                        $pObject = $pUtil->parse($manager->phone, 'RU');
                        $number = explode(" ", str_replace("-", " ", $pUtil->format($pObject, 1)));
                        $number[1] = "(" . $number[1] . ")";
                        $number = implode(" ", $number);
                    } else {
                        $number = null;
                    }
                    $mans[$manager->user_id] = [
                        'id' => $manager->user_id,
                        'name' => $manager->name,
                        'city' => $manager->city,
                        'phone' => $number,
                        'phoneExt' => $manager->additional_number,
                    ];
                }
                return array_values($mans);
            },
            'products' => function (self $model) {return (\Yii::$app->language == "ru") ? ProductVeryShort::find()->joinWith(['productSpheres'])->andWhere(['sphere_id' => $model->sphere_id])->orderBy('name ASC')->all() : [];},
            'spheres' => function (self $model) {return $this->getTree($model->sphere_id);},
        ];
    }
}
