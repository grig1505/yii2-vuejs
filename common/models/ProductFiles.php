<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "product_files".
 *
 * @property int $product_file_id
 * @property int $product_id
 * @property string $name
 * @property string $path
 * @property int $created_at
 * @property int $access_level
 *
 * @property Product $product
 */
class ProductFiles extends \yii\db\ActiveRecord
{
    const ACCESS_ALL = 0;
    const ACCESS_ONLY_USERS = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id'], 'required'],
            [['product_id', 'created_at', 'access_level'], 'integer'],
            [['path'], 'string', 'max' => 800],
            [['name'], 'string', 'max' => 900],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'product_id']],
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
            'product_file_id' => Yii::t('app', 'Product File ID'),
            'product_id' => Yii::t('app', 'Product ID'),
            'name' => Yii::t('app', 'Name'),
            'path' => Yii::t('app', 'Path'),
            'created_at' => Yii::t('app', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['product_id' => 'product_id']);
    }
}
