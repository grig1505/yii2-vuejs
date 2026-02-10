<?php

namespace common\traits;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Trait SoftDeleteQueryTrait
 */
trait SoftDeleteQueryTrait
{
    /**
     * @var string the name of the ActiveRecord class.
     */
    public $modelClass;

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        /** @var ActiveRecord|SoftDeleteTrait $modelClass */
        $modelClass = $this->modelClass;
        if ($modelClass::$softDelete) {
            $this->notDeleted();
        }
    }

    /**
     * @return $this
     */
    public function notDeleted()
    {
        /** @var ActiveRecord|SoftDeleteTrait $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere([$modelClass::tableName() . '.[[' . $modelClass::$softDeleteAttribute . ']]' => null]);
    }

    /**
     * @return $this
     */
    public function deleted()
    {
        /** @var ActiveRecord|SoftDeleteTrait $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere(['not', [$modelClass::tableName() . '.[[' . $modelClass::$softDeleteAttribute . ']]' => null]]);
    }
}