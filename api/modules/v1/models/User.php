<?php

namespace api\modules\v1\models;

use \common\models\UserCategory;

class User extends \common\models\User
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'name',
            'email',
            'phone',
            'company',
            'country' => function (self $model) {
                return $model->getCountry($model->country);
            },
            'city',
        ];
    }

    /**
     * @inheritdoc
     */
    public function getManagers()
    {
        return array_map(function ($a) {
            if ($a->manager_id) {
                $manager = User::findOne($a->manager_id);
            } else {
                $manager = User::find()
                    ->joinWith('userCategories')
                    ->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
                    ->andWhere([UserCategory::tableName() . '.category_id' => $a->category->category_id])
                    ->distinct()->one();
                if (empty($manager)) {
                    $manager = new User();
                }
            }

            if ($manager->phone) {
                $pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
                $pObject = $pUtil->parse($manager->phone, 'RU');
                $number = explode(" ", str_replace("-", " ", $pUtil->format($pObject, 1)));
                $number[1] = "(" . $number[1] . ")";
                $number = implode(" ", $number);
            } else {
                $number = null;
            }

            return [
                'id' => $a->manager_id,
                'department' => $a->category->name,
                'departmentId' => $a->category->category_id,
                'name' => $manager->name,
                'city' => $manager->city,
                'phone' => $number,
                'phoneExt' => $manager->additional_number];
        }, $this->getUserCategories()->all());
    }
}
