<?php

namespace common\models;

use common\components\TreeTraitSphere;

use common\traits\SoftDeleteQueryTrait;
use common\traits\SoftDeleteTrait;

use common\components\multilingual\db\MultilingualQuery;
use common\components\multilingual\behaviors\MultilingualBehavior;
use common\components\multilingual\db\MultilingualLabelsTrait;
use common\components\multilingual\db\MultilingualTrait;

use Yii;
use yii\db\ActiveQuery;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "sphere".
 *
 * @property int $sphere_id
 * @property int $parent_id
 * @property string $slug
 * @property string $original_id
 * @property int $level
 * @property string $name
 * @property string $description
 * @property int $created_at
 * @property int $deleted_at
 *
 * @property ProductSphere[] $productSpheres
 * @property ProductSphere[] $productSpheres0
 */
class SphereAll extends \yii\db\ActiveRecord
{
    //use SoftDeleteTrait;
    use TreeTraitSphere;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%sphere}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'level', 'created_at', 'deleted_at'], 'integer'],
            [['slug'],'safe'],
            [['original_id'], 'string', 'max' => 300],
            [['name'], 'string', 'max' => 255],
            [['description'], 'string'],
        ];
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
            'multilingual' => [
                'class' => MultilingualBehavior::class,
                'attributes' => [
                    'name', 'description'
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'sphere_id' => Yii::t('main', 'Sphere ID'),
            'parent_id' => Yii::t('main', 'Parent ID'),
            'original_id' => Yii::t('main', 'Original ID'),
            'level' => Yii::t('main', 'Level'),
            'name' => Yii::t('main', 'Name'),
            'description' => Yii::t('main', 'Description'),
            'created_at' => Yii::t('main', 'Created At'),
            'deleted_at' => Yii::t('main', 'Deleted at'),
        ];
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSphereLangs()
    {
        return $this->hasMany(SphereLang::class, ['owner_id' => 'sphere_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductSpheres()
    {
        return $this->hasMany(ProductSphere::class, ['product_id' => 'sphere_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductSpheres0()
    {
        return $this->hasMany(ProductSphere::class, ['sphere_id' => 'sphere_id']);
    }

    public static function getFilterMappingTop()
    {
        $result = [];
        foreach (self::find()->parent()->all() as $entity)
            $result[$entity->sphere_id] = $entity->name;
        return $result;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(SphereAll::class, ['sphere_id' => 'parent_id']);
    }

    /**
     * @return SphereQuery
     */
    public static function find()
    {
        return new SphereQuery2(get_called_class());
    }
}

/**
 * Class SphereQuery
 * @package common\models
 */
class SphereQuery2 extends ActiveQuery
{
    use MultilingualTrait;
    //use SoftDeleteQueryTrait;
    
    /**
     * @return $this
     */
    public function parent()
    {
        return $this->andWhere([$this->modelClass::tableName() . '.[[parent_id]]' => null]);
    }

    /**
     * @return $this
     */
    public function notParent()
    {
        return $this->andWhere(['>', $this->modelClass::tableName() . '.[[parent_id]]', 0])
            ->andWhere($this->modelClass::tableName() . '.parent_id IS NOT NULL');
    }

    /**
     * @return $this
     */
    public function not($id)
    {
        return $this->andWhere(['<>', $this->modelClass::tableName() . '.[[sphere_id]]', $id]);
    }
}
