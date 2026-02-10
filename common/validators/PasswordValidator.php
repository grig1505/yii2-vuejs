<?php

namespace common\validators;

use yii\validators\Validator;

class PasswordValidator extends Validator
{
    public function validateAttribute($model, $attribute)
    {
        Validator::createValidator('string', $model, $attribute, ['min' => 6, 'max' => 72])->validateAttribute($model, $attribute);
        Validator::createValidator('match', $model, $attribute, ['pattern' => '/^[\S]+$/u'])->validateAttribute($model, $attribute);
    }
}