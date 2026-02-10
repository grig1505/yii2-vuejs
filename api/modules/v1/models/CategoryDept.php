<?php

namespace api\modules\v1\models;

use Yii;

class CategoryDept extends \common\models\Category
{
    public $parent = [];

    public function getTop($id)
    {
        $cats = CategoryFull::find()
            ->andWhere(['=', 'category_id', $id])
            ->all();
        foreach ($cats as $cat) {
            if ($cat->parent_id) {
                $this->getTop($cat->parent_id);
            } else {
                $this->parent = [
                    "id" => $cat->category_id,
                    "title" => $cat->name,
                ];
            }
        }
        return $this->parent;
    }

    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'category_id',
            'department_id' => function (self $model) { $top = $this->getTop($model->category_id)["id"]; return $top == $model->category_id ? null : $top; },
            'title' => 'name',
            'description',
        ];
    }
}