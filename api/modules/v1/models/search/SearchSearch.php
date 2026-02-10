<?php

namespace api\modules\v1\models\search;

use api\modules\v1\models\CategoryDept;
use api\modules\v1\models\CategoryShort;
use api\modules\v1\models\ProductLong;
use api\modules\v1\models\ProductShort;
use api\modules\v1\models\SphereDept;
use api\modules\v1\models\SphereShort;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Class SearchSearch
 */
class SearchSearch extends Model
{
    public function autocomplete($search)
    {
        $cats = CategoryShort::find()
            ->joinWith(['translation'])
            ->andWhere(['like', 'category_lang.name', $search])
            ->orderBy('category_lang.name')
            ->limit(20)
            ->all();
        $spheres = SphereShort::find()
            ->joinWith(['translation'])
            ->andWhere(['like', 'sphere_lang.name', $search])
            ->orderBy('sphere_lang.name')
            ->limit(20)
            ->all();
        if (\Yii::$app->language == "ru") {
            $prods = ProductShort::find()
                ->andWhere(['like', 'name', $search])
                ->orderBy('name')
                ->limit(20)
                ->all();
        } else {
            $prods = [];
        }

        return $result = array_merge($cats, $spheres, $prods);

        return array_slice($result, 0, 20);
    }

    public function search($search)
    {
        $cats = CategoryDept::find()
            ->joinWith(['translation'])
            ->andWhere(['like', 'category_lang.name', $search])
            ->orderBy('category_lang.name')
            ->limit(20)
            ->all();
        $spheres = SphereDept::find()
            ->joinWith(['translation'])
            ->andWhere(['like', 'sphere_lang.name', $search])
            ->orderBy('sphere_lang.name')
            ->limit(20)
            ->all();
        if (\Yii::$app->language == "ru") {
            $prods = ProductLong::find()
                ->andWhere(['like', 'name', $search])
                ->orderBy('name')
                ->limit(20)
                ->all();
        } else {
            $prods = [];
        }

        return [
            "products" => $prods,
            "categories" => $cats,
            "spheres" => $spheres,
        ];
    }

    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */
    public function searchDepartment($params, $departmentId, $search)
    {
        $this->load($params, '');
        if (!$this->validate()) {
            return $this;
        }
        $query = ProductLong::find()
            ->joinWith('productCategories')
            ->andWhere(['like', ProductLong::tableName() . '.name', $search])
            ->andWhere(['=', \common\models\ProductCategory::tableName() . '.category_id', $departmentId])
            ->orderBy(ProductLong::tableName() . '.name')
        ;
        if (\Yii::$app->language != "ru") {
            $query->andWhere(['=', \common\models\ProductCategory::tableName() . '.category_id', 'neverhappen']);
        }
        return new ActiveDataProvider([
            'query' => $query,
            //'sort' => ['defaultOrder' => ['name' => SORT_ASC]],
        ]);
    }
}
