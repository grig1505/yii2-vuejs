<?php

namespace api\modules\v1\models;

use common\models\Category;
use common\models\CategoryLang;
use Yii;

class DepartmentDetail extends \common\models\Category
{
    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */

    public function getTree($id)
    {
        $arr = [];
        $cats = CategoryShort::find()
            ->andWhere(['=', 'parent_id', $id])
	        ->orderBy('order')
            ->all();
        foreach ($cats as $cat) {
            $url = $cat->name;
            if (\Yii::$app->language != "en" AND \Yii::$app->language != "ru") {
                $res = CategoryLang::find()
                    ->select(['name'])
                    ->andWhere(['=', 'owner_id', $cat->category_id])
                    ->andWhere(['=', 'language', 'en'])
                    ->one();
                if (is_null($res)) {
                    $res = Category::find()
                        ->andWhere(['=', 'category_id', $cat->category_id])
                        ->one();
                    if ($res->name) {
                        $url = $res->name;
                    }
                } else if (isset($res->name) AND $res->name) {
                    $url = $res->name;
                }
            }
            $arr[] = [
                "id" => $cat->category_id,
                "title" => $cat->name,
                "url" => $url,
                "children" => $this->getTree($cat->category_id),
            ];
        }
        return $arr;
    }

    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */

    public function getSphereTree($id)
    {
        $arr = [];
        $cats = SphereShort::find()
            ->andWhere(['=', 'parent_id', $id])
            ->all();

        foreach ($cats as $cat) {
            $arr[] = [
                "id" => $cat->sphere_id,
                "title" => $cat->name,
                "children" => $this->getSphereTree($cat->sphere_id),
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
            'id' => 'category_id',
            'original_id',
            'title' => 'name',
            'description',
            'meta_description',
            'manager' => function (self $model) {
                $mans = [];
                if (!empty($model["category_id"])) {
                    $ident = Yii::$app->user->identity;
                    if ($ident) {
                        foreach ($ident->getManagers() as $manager) {
                            if ($manager["departmentId"] == $model["category_id"] && $manager["id"]) {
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
                        ->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $model["category_id"]])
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
            'categories' => function (self $model) {return $this->getTree($model->category_id);},
            'spheres' => function (self $model) {return $this->getSphereTree($model->category_id);},
            'url' => function (self $model) {
                if (\Yii::$app->language == "en" OR \Yii::$app->language == "ru") {
                    return $model->name;
                } else {
                    $res = CategoryLang::find()
                        ->select(['name'])
                        ->andWhere(['=', 'owner_id', $model->category_id])
                        ->andWhere(['=', 'language', 'en'])
                        ->one();
                    if (is_null($res)) {
                        $res = Category::find()
                            ->andWhere(['=', 'category_id', $model->category_id])
                            ->one();
                        if ($res->name) {
                            return $res->name;
                        }
                    }
                    if (isset($res->name) AND $res->name) {
                        return $res->name;
                    }
                    return $model->name;
                }
            },
        ];
    }
}
