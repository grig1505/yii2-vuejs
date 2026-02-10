<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "product_sphere".
 *
 * @property int $product_sphere_id
 * @property int $product_id
 * @property int $sphere_id
 * @property int $created_at
 *
 * @property Sphere $product
 * @property Sphere $sphere
 */
class ProductSphere extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_sphere';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'sphere_id'], 'required'],
            [['product_id', 'sphere_id', 'created_at'], 'integer'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'product_id']],
            [['sphere_id'], 'exist', 'skipOnError' => true, 'targetClass' => Sphere::class, 'targetAttribute' => ['sphere_id' => 'sphere_id']],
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
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'product_sphere_id' => Yii::t('app', 'Product Sphere ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'sphere_id' => Yii::t('app', 'Sphere ID'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Sphere::class, ['sphere_id' => 'product_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSphere()
    {
        return $this->hasOne(Sphere::class, ['sphere_id' => 'sphere_id']);
    }
}
