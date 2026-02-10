<?php

namespace common\validators;

use yii\validators\Validator;

class EmailValidator extends Validator
{
    public function validateAttribute($model, $attribute)
    {
        Validator::createValidator('filter', $model, $attribute, ['filter' => 'trim'])->validateAttribute($model, $attribute);
        Validator::createValidator('string', $model, $attribute, ['min' => 2, 'max' => 150])->validateAttribute($model, $attribute);
        Validator::createValidator('email', $model, $attribute)->validateAttribute($model, $attribute);
    }
}