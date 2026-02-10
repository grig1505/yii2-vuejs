<?php

namespace api\modules\v1\models;

use Yii;

class SphereDept extends \common\models\Sphere
{
    public $parent = [];

    public function getTop($id)
    {
        $cats = SphereShort::find()
            ->andWhere(['=', 'sphere_id', $id])
            ->all();
        foreach ($cats as $cat) {
            if ($cat->parent_id) {
                $this->getTop($cat->parent_id);
            } else {
                $this->parent = [
                    "id" => $cat->sphere_id,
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
            'id' => 'sphere_id',
            'department_id' => function (self $model) { $top = $this->getTop($model->sphere_id)["id"]; return $top == $model->sphere_id ? null : $top; },
            'title' => 'name',
            'description',
        ];
    }
}