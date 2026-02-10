<?php

namespace common\traits;

use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;

/**
 * Trait SoftDeleteTrait
 */
trait SoftDeleteTrait
{
    /**
     * @var string
     */
    public static $softDeleteAttribute = 'deleted_at';

    /**
     * @var bool
     */
    public static $softDelete = true;

    /**
     * @return bool
     */
    public function beforeSoftDelete()
    {
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function afterSoftDelete()
    {
    }

    /**
     * @return bool
     */
    public function isDeleted()
    {
        $attribute = static::$softDeleteAttribute;
        return !empty($this->$attribute);
    }

    /**
     * @return bool
     */
    public function isNotDeleted()
    {
        return !$this->isDeleted();
    }

    /**
     * @return int
     */
    protected static function getSoftDeleteTime()
    {
        return time();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public static function find()
    {
        $query = parent::find();
        if (static::$softDelete) {
            $query->andWhere([static::tableName() . '.' . static::$softDeleteAttribute => null]);
        }
        return $query;
    }

    /**
     * @return bool
     * @throws InvalidConfigException
     */
    public function delete()
    {
        if (!static::$softDelete) {
            $result = parent::delete();
        } else {
            $this->checkAttribute();
            if (!$this->beforeSoftDelete()) {
                $result = false;
            } else {
                $attribute = static::$softDeleteAttribute;
                $this->$attribute = static::getSoftDeleteTime();
                $result = $this->save(false, [$attribute]);
                $this->afterSoftDelete();
            }
        }
        return $result;
    }

    /**
     * @return bool
     * @throws InvalidConfigException
     */
    public function forceDelete()
    {
        $softDelete = static::$softDelete;
        static::$softDelete = false;
        $result = $this->delete();
        static::$softDelete = $softDelete;
        return $result;
    }

    /**
     * @param array|string|null $condition
     * @param array $params
     * @return int
     * @throws \Exception
     */
    public static function deleteAll($condition = null, $params = [])
    {
        if (!static::$softDelete) {
            $result = parent::deleteAll($condition, $params);
        } else {
            $attribute = static::$softDeleteAttribute;
            if (is_array($condition)) {
                $operator = reset($condition);
                $key = key($condition);
                if (is_string($key)) {
                    $operator = $key;
                } else {
                    $operator = strtolower($operator);
                }
                switch ($operator) {
                    case 'and':
                        $condition[] = [$attribute => null];
                        break;
                    case 'or':
                        $condition = ['and',
                            $condition,
                            [$attribute => null]
                        ];
                        break;
                    default:
                        $condition = ArrayHelper::merge($condition, [$attribute => null]);
                }
            } else {
                throw new \Exception('Not support');
            }
            $result = parent::updateAll([$attribute => static::getSoftDeleteTime()], $condition, $params);
        }
        return $result;
    }

    /**
     * @param null $condition
     * @param array $params
     * @return int
     * @throws \Exception
     */
    public static function forceDeleteAll($condition = null, $params = [])
    {
        $softDelete = static::$softDelete;
        static::$softDelete = false;
        $result = static::deleteAll($condition, $params);
        static::$softDelete = $softDelete;
        return $result;
    }

    /**
     * @param bool $save
     * @return bool
     * @throws InvalidConfigException
     */
    public function restore(bool $save = true)
    {
        if (!static::$softDelete || $this->isNotDeleted()) {
            return false;
        }
        $this->checkAttribute();
        $attribute = static::$softDeleteAttribute;
        $this->$attribute = null;
        if ($save) {
            return $this->save(false, [$attribute]);
        }
        return true;
    }

    /**
     * @throws InvalidConfigException
     */
    protected function checkAttribute()
    {
        $attribute = static::$softDeleteAttribute;
        if (!$this->hasAttribute($attribute) && !$this->hasProperty($attribute)) {
            throw new InvalidConfigException(sprintf('`%s` has no attribute named `%s`.', get_class($this), $attribute));
        }
    }
}